<?php
/**
 * User Class
 * School Uniform Inventory Management System
 */

class User {
    private $pdo;
    private $id;
    private $name;
    private $username;
    private $role;
    private $status;
    
    public function __construct($pdo, $id = null) {
        $this->pdo = $pdo;
        if ($id) {
            $this->load($id);
        }
    }
    
    /**
     * Load user data from database
     */
    public function load($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT id, name, username, role, status FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                $this->id = $user['id'];
                $this->name = $user['name'];
                $this->username = $user['username'];
                $this->role = $user['role'];
                $this->status = $user['status'];
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("User load error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($name, $username, $password = null) {
        try {
            if ($password) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $this->pdo->prepare("UPDATE users SET name = ?, username = ?, password = ? WHERE id = ?");
                $stmt->execute([$name, $username, $hashedPassword, $this->id]);
            } else {
                $stmt = $this->pdo->prepare("UPDATE users SET name = ?, username = ? WHERE id = ?");
                $stmt->execute([$name, $username, $this->id]);
            }
            
            // Reload user data
            $this->load($this->id);
            return true;
        } catch (PDOException $e) {
            error_log("Update profile error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Verify current password
     */
    public function verifyPassword($password) {
        try {
            $stmt = $this->pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$this->id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                return password_verify($password, $user['password']);
            }
            return false;
        } catch (PDOException $e) {
            error_log("Verify password error: " . $e->getMessage());
            return false;
        }
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getUsername() { return $this->username; }
    public function getRole() { return $this->role; }
    public function getStatus() { return $this->status; }
    
    // Setters
    public function setName($name) { $this->name = $name; }
    public function setUsername($username) { $this->username = $username; }
    
    /**
     * Get user data as array
     */
    public function toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'role' => $this->role,
            'status' => $this->status
        ];
    }
}

