<?php
/**
 * Uniform Management Functions
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Get all uniforms with optional filters
 * @param array $filters
 * @return array
 */
function getAllUniforms($filters = []) {
    $pdo = getDBConnection();
    
    $sql = "SELECT * FROM uniforms WHERE 1=1";
    $params = [];
    
    if (!empty($filters['category'])) {
        $sql .= " AND category = ?";
        $params[] = $filters['category'];
    }
    
    if (!empty($filters['size'])) {
        $sql .= " AND size = ?";
        $params[] = $filters['size'];
    }
    
    if (!empty($filters['status'])) {
        $sql .= " AND status = ?";
        $params[] = $filters['status'];
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND (name LIKE ? OR category LIKE ?)";
        $searchTerm = '%' . $filters['search'] . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $sql .= " ORDER BY name, size";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get uniforms error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get uniform by ID
 * @param int $id
 * @return array|false
 */
function getUniformById($id) {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM uniforms WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get uniform error: " . $e->getMessage());
        return false;
    }
}

/**
 * Add new uniform
 * @param array $data
 * @return int|false Returns uniform ID on success, false on failure
 */
function addUniform($data) {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO uniforms (name, category, size, quantity, price, status, description)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['name'],
            $data['category'],
            $data['size'],
            $data['quantity'],
            $data['price'],
            $data['status'] ?? 'available',
            $data['description'] ?? ''
        ]);
        
        $uniformId = $pdo->lastInsertId();
        
        // Log inventory change
        logInventoryChange($uniformId, 'add', $data['quantity'], 0, $data['quantity'], getCurrentUserId());
        
        return $uniformId;
    } catch (PDOException $e) {
        error_log("Add uniform error: " . $e->getMessage());
        return false;
    }
}

/**
 * Update uniform
 * @param int $id
 * @param array $data
 * @return bool
 */
function updateUniform($id, $data) {
    $pdo = getDBConnection();
    
    try {
        // Get current quantity for logging
        $current = getUniformById($id);
        if (!$current) {
            return false;
        }
        
        $stmt = $pdo->prepare("
            UPDATE uniforms 
            SET name = ?, category = ?, size = ?, quantity = ?, price = ?, status = ?, description = ?
            WHERE id = ?
        ");
        
        $stmt->execute([
            $data['name'],
            $data['category'],
            $data['size'],
            $data['quantity'],
            $data['price'],
            $data['status'] ?? 'available',
            $data['description'] ?? '',
            $id
        ]);
        
        // Log inventory change if quantity changed
        if ($current['quantity'] != $data['quantity']) {
            $quantityChange = $data['quantity'] - $current['quantity'];
            logInventoryChange($id, 'update', $quantityChange, $current['quantity'], $data['quantity'], getCurrentUserId());
        }
        
        return true;
    } catch (PDOException $e) {
        error_log("Update uniform error: " . $e->getMessage());
        return false;
    }
}

/**
 * Delete uniform
 * @param int $id
 * @return bool
 */
function deleteUniform($id) {
    $pdo = getDBConnection();
    
    try {
        $uniform = getUniformById($id);
        if (!$uniform) {
            return false;
        }
        
        $stmt = $pdo->prepare("DELETE FROM uniforms WHERE id = ?");
        $stmt->execute([$id]);
        
        // Log inventory change
        logInventoryChange($id, 'delete', -$uniform['quantity'], $uniform['quantity'], 0, getCurrentUserId());
        
        return true;
    } catch (PDOException $e) {
        error_log("Delete uniform error: " . $e->getMessage());
        return false;
    }
}

/**
 * Update uniform stock (for issue/return)
 * @param int $uniformId
 * @param int $quantityChange Positive for return, negative for issue
 * @return bool
 */
function updateUniformStock($uniformId, $quantityChange) {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("UPDATE uniforms SET quantity = quantity + ? WHERE id = ?");
        return $stmt->execute([$quantityChange, $uniformId]);
    } catch (PDOException $e) {
        error_log("Update stock error: " . $e->getMessage());
        return false;
    }
}

/**
 * Log inventory change
 * @param int $uniformId
 * @param string $actionType
 * @param int $quantityChange
 * @param int $previousQuantity
 * @param int $newQuantity
 * @param int $performedBy
 * @param string $notes
 * @return bool
 */
function logInventoryChange($uniformId, $actionType, $quantityChange, $previousQuantity, $newQuantity, $performedBy, $notes = '') {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO inventory_logs (uniform_id, action_type, quantity_change, previous_quantity, new_quantity, performed_by, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        return $stmt->execute([
            $uniformId,
            $actionType,
            $quantityChange,
            $previousQuantity,
            $newQuantity,
            $performedBy,
            $notes
        ]);
    } catch (PDOException $e) {
        error_log("Log inventory change error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get available sizes
 * @return array
 */
function getAvailableSizes() {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->query("SELECT DISTINCT size FROM uniforms ORDER BY 
            CASE size
                WHEN 'Extra Small' THEN 1
                WHEN 'Small' THEN 2
                WHEN 'Medium' THEN 3
                WHEN 'Large' THEN 4
                WHEN 'Extra Large' THEN 5
                WHEN 'XXL' THEN 6
                ELSE 7
            END, size");
        $sizes = $stmt->fetchAll(PDO::FETCH_COLUMN);
        return $sizes ?: ['Extra Small', 'Small', 'Medium', 'Large', 'Extra Large', 'XXL'];
    } catch (PDOException $e) {
        return ['Extra Small', 'Small', 'Medium', 'Large', 'Extra Large', 'XXL'];
    }
}

/**
 * Get available categories
 * @return array
 */
function getAvailableCategories() {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->query("SELECT DISTINCT category FROM uniforms ORDER BY category");
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
        return $categories ?: ['Shirt', 'Pants', 'Skirt', 'Blouse', 'Jacket'];
    } catch (PDOException $e) {
        return ['Shirt', 'Pants', 'Skirt', 'Blouse', 'Jacket'];
    }
}

