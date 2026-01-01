<?php
/**
 * Uniform Logs Functions (Out/In Tracking)
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/uniforms.php';

/**
 * Issue uniform to student (Out)
 * @param array $data
 * @return int|false Returns log ID on success, false on failure
 */
function issueUniform($data) {
    $pdo = getDBConnection();
    
    try {
        // Check if uniform has enough stock
        $uniform = getUniformById($data['uniform_id']);
        if (!$uniform || $uniform['quantity'] < $data['quantity']) {
            return false;
        }
        
        // Start transaction
        $pdo->beginTransaction();
        
        // Insert log
        $stmt = $pdo->prepare("
            INSERT INTO uniform_logs (student_id, uniform_id, quantity, status, date_issued, staff_id, notes)
            VALUES (?, ?, ?, 'out', NOW(), ?, ?)
        ");
        
        $stmt->execute([
            $data['student_id'],
            $data['uniform_id'],
            $data['quantity'],
            $data['staff_id'],
            $data['notes'] ?? ''
        ]);
        
        $logId = $pdo->lastInsertId();
        
        // Update uniform stock (decrease)
        if (!updateUniformStock($data['uniform_id'], -$data['quantity'])) {
            throw new Exception("Failed to update stock");
        }
        
        // Log inventory change
        $newQuantity = $uniform['quantity'] - $data['quantity'];
        logInventoryChange(
            $data['uniform_id'],
            'issue',
            -$data['quantity'],
            $uniform['quantity'],
            $newQuantity,
            $data['staff_id'],
            "Issued to student ID: {$data['student_id']}"
        );
        
        $pdo->commit();
        return $logId;
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Issue uniform error: " . $e->getMessage());
        return false;
    }
}

/**
 * Return uniform from student (In)
 * @param int $logId
 * @param int $staffId
 * @param string $notes
 * @return bool
 */
function returnUniform($logId, $staffId, $notes = '') {
    $pdo = getDBConnection();
    
    try {
        // Get the log entry
        $stmt = $pdo->prepare("SELECT * FROM uniform_logs WHERE id = ? AND status = 'out' AND date_returned IS NULL");
        $stmt->execute([$logId]);
        $log = $stmt->fetch();
        
        if (!$log) {
            return false;
        }
        
        // Start transaction
        $pdo->beginTransaction();
        
        // Update log
        $stmt = $pdo->prepare("
            UPDATE uniform_logs 
            SET status = 'in', date_returned = NOW(), notes = CONCAT(IFNULL(notes, ''), ' | Returned: ', ?)
            WHERE id = ?
        ");
        $stmt->execute([$notes, $logId]);
        
        // Update uniform stock (increase)
        if (!updateUniformStock($log['uniform_id'], $log['quantity'])) {
            throw new Exception("Failed to update stock");
        }
        
        // Get current uniform quantity
        $uniform = getUniformById($log['uniform_id']);
        
        // Log inventory change
        logInventoryChange(
            $log['uniform_id'],
            'return',
            $log['quantity'],
            $uniform['quantity'] - $log['quantity'],
            $uniform['quantity'],
            $staffId,
            "Returned by student ID: {$log['student_id']}"
        );
        
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Return uniform error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get uniform logs with filters
 * @param array $filters
 * @return array
 */
function getUniformLogs($filters = []) {
    $pdo = getDBConnection();
    
    $sql = "
        SELECT ul.*, 
               u1.name as student_name, 
               u1.username as student_username,
               u2.name as staff_name,
               un.name as uniform_name,
               un.category as uniform_category,
               un.size as uniform_size
        FROM uniform_logs ul
        JOIN users u1 ON ul.student_id = u1.id
        JOIN users u2 ON ul.staff_id = u2.id
        JOIN uniforms un ON ul.uniform_id = un.id
        WHERE 1=1
    ";
    
    $params = [];
    
    if (!empty($filters['student_id'])) {
        $sql .= " AND ul.student_id = ?";
        $params[] = $filters['student_id'];
    }
    
    if (!empty($filters['status'])) {
        $sql .= " AND ul.status = ?";
        $params[] = $filters['status'];
    }
    
    if (!empty($filters['uniform_id'])) {
        $sql .= " AND ul.uniform_id = ?";
        $params[] = $filters['uniform_id'];
    }
    
    if (!empty($filters['date_from'])) {
        $sql .= " AND DATE(ul.date_issued) >= ?";
        $params[] = $filters['date_from'];
    }
    
    if (!empty($filters['date_to'])) {
        $sql .= " AND DATE(ul.date_issued) <= ?";
        $params[] = $filters['date_to'];
    }
    
    $sql .= " ORDER BY ul.created_at DESC";
    
    if (!empty($filters['limit'])) {
        $sql .= " LIMIT " . (int)$filters['limit'];
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get uniform logs error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get uniform log by ID
 * @param int $id
 * @return array|false
 */
function getUniformLogById($id) {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("
            SELECT ul.*, 
                   u1.name as student_name, 
                   u2.name as staff_name,
                   un.name as uniform_name,
                   un.size as uniform_size
            FROM uniform_logs ul
            JOIN users u1 ON ul.student_id = u1.id
            JOIN users u2 ON ul.staff_id = u2.id
            JOIN uniforms un ON ul.uniform_id = un.id
            WHERE ul.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get uniform log error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get uniforms currently out (not returned)
 * @param int $studentId Optional student ID filter
 * @return array
 */
function getUniformsOut($studentId = null) {
    $filters = [
        'status' => 'out'
    ];
    
    if ($studentId) {
        $filters['student_id'] = $studentId;
    }
    
    $logs = getUniformLogs($filters);
    
    // Filter only those not returned
    return array_filter($logs, function($log) {
        return $log['date_returned'] === null;
    });
}

