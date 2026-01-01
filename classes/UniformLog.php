<?php
/**
 * Uniform Log Class
 * School Uniform Inventory Management System
 */

class UniformLog {
    private $pdo;
    private $id;
    private $studentId;
    private $uniformId;
    private $quantity;
    private $status;
    private $dateIssued;
    private $dateReturned;
    private $staffId;
    private $notes;
    
    public function __construct($pdo, $id = null) {
        $this->pdo = $pdo;
        if ($id) {
            $this->load($id);
        }
    }
    
    /**
     * Load log data from database
     */
    public function load($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM uniform_logs WHERE id = ?");
            $stmt->execute([$id]);
            $log = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($log) {
                $this->id = $log['id'];
                $this->studentId = $log['student_id'];
                $this->uniformId = $log['uniform_id'];
                $this->quantity = $log['quantity'];
                $this->status = $log['status'];
                $this->dateIssued = $log['date_issued'];
                $this->dateReturned = $log['date_returned'];
                $this->staffId = $log['staff_id'];
                $this->notes = $log['notes'];
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("UniformLog load error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Issue uniform (create new log)
     */
    public function issue($studentId, $uniformId, $quantity, $staffId, $notes = '') {
        try {
            $this->pdo->beginTransaction();
            
            // Check stock
            $stmt = $this->pdo->prepare("SELECT quantity FROM uniforms WHERE id = ?");
            $stmt->execute([$uniformId]);
            $uniform = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$uniform || $uniform['quantity'] < $quantity) {
                $this->pdo->rollBack();
                return false;
            }
            
            // Create log
            $stmt = $this->pdo->prepare("
                INSERT INTO uniform_logs (student_id, uniform_id, quantity, status, date_issued, staff_id, notes)
                VALUES (?, ?, ?, 'out', NOW(), ?, ?)
            ");
            $stmt->execute([$studentId, $uniformId, $quantity, $staffId, $notes]);
            $this->id = $this->pdo->lastInsertId();
            
            // Update stock
            $stmt = $this->pdo->prepare("UPDATE uniforms SET quantity = quantity - ? WHERE id = ?");
            $stmt->execute([$quantity, $uniformId]);
            
            $this->pdo->commit();
            $this->load($this->id);
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Issue uniform error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Return uniform
     */
    public function returnUniform($staffId, $notes = '') {
        try {
            if ($this->status !== 'out' || $this->dateReturned !== null) {
                return false;
            }
            
            $this->pdo->beginTransaction();
            
            // Update log
            $stmt = $this->pdo->prepare("
                UPDATE uniform_logs 
                SET status = 'in', date_returned = NOW(), notes = CONCAT(IFNULL(notes, ''), ' | Returned: ', ?)
                WHERE id = ?
            ");
            $stmt->execute([$notes, $this->id]);
            
            // Update stock
            $stmt = $this->pdo->prepare("UPDATE uniforms SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$this->quantity, $this->uniformId]);
            
            $this->pdo->commit();
            $this->load($this->id);
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Return uniform error: " . $e->getMessage());
            return false;
        }
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getStudentId() { return $this->studentId; }
    public function getUniformId() { return $this->uniformId; }
    public function getQuantity() { return $this->quantity; }
    public function getStatus() { return $this->status; }
    public function getDateIssued() { return $this->dateIssued; }
    public function getDateReturned() { return $this->dateReturned; }
    public function getStaffId() { return $this->staffId; }
    public function getNotes() { return $this->notes; }
    
    /**
     * Get log data as array
     */
    public function toArray() {
        return [
            'id' => $this->id,
            'student_id' => $this->studentId,
            'uniform_id' => $this->uniformId,
            'quantity' => $this->quantity,
            'status' => $this->status,
            'date_issued' => $this->dateIssued,
            'date_returned' => $this->dateReturned,
            'staff_id' => $this->staffId,
            'notes' => $this->notes
        ];
    }
}

