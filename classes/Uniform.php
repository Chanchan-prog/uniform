<?php
/**
 * Uniform Class
 * School Uniform Inventory Management System
 */

class Uniform {
    private $pdo;
    private $id;
    private $name;
    private $category;
    private $size;
    private $quantity;
    private $price;
    private $status;
    private $description;
    
    public function __construct($pdo, $id = null) {
        $this->pdo = $pdo;
        if ($id) {
            $this->load($id);
        }
    }
    
    /**
     * Load uniform data from database
     */
    public function load($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM uniforms WHERE id = ?");
            $stmt->execute([$id]);
            $uniform = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($uniform) {
                $this->id = $uniform['id'];
                $this->name = $uniform['name'];
                $this->category = $uniform['category'];
                $this->size = $uniform['size'];
                $this->quantity = $uniform['quantity'];
                $this->price = $uniform['price'];
                $this->status = $uniform['status'];
                $this->description = $uniform['description'];
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Uniform load error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create new uniform
     */
    public function create($data) {
        try {
            $stmt = $this->pdo->prepare("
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
            
            $this->id = $this->pdo->lastInsertId();
            $this->load($this->id);
            return true;
        } catch (PDOException $e) {
            error_log("Create uniform error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update uniform
     */
    public function update($data) {
        try {
            $stmt = $this->pdo->prepare("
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
                $this->id
            ]);
            
            $this->load($this->id);
            return true;
        } catch (PDOException $e) {
            error_log("Update uniform error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete uniform
     */
    public function delete() {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM uniforms WHERE id = ?");
            $stmt->execute([$this->id]);
            return true;
        } catch (PDOException $e) {
            error_log("Delete uniform error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update stock quantity
     */
    public function updateStock($quantityChange) {
        try {
            $stmt = $this->pdo->prepare("UPDATE uniforms SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$quantityChange, $this->id]);
            $this->load($this->id);
            return true;
        } catch (PDOException $e) {
            error_log("Update stock error: " . $e->getMessage());
            return false;
        }
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getCategory() { return $this->category; }
    public function getSize() { return $this->size; }
    public function getQuantity() { return $this->quantity; }
    public function getPrice() { return $this->price; }
    public function getStatus() { return $this->status; }
    public function getDescription() { return $this->description; }
    
    /**
     * Get uniform data as array
     */
    public function toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'size' => $this->size,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'status' => $this->status,
            'description' => $this->description
        ];
    }
}

