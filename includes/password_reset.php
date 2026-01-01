<?php
/**
 * Password Reset Functions
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Generate password reset token
 * @param int $userId
 * @return string|false Returns token on success, false on failure
 */
function generatePasswordResetToken($userId) {
    $pdo = getDBConnection();
    
    try {
        // Generate secure random token
        $token = bin2hex(random_bytes(32));
        
        // Set expiry to 1 hour from now
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Store token in database
        $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
        $stmt->execute([$token, $expiry, $userId]);
        
        return $token;
    } catch (PDOException $e) {
        error_log("Generate reset token error: " . $e->getMessage());
        return false;
    }
}

/**
 * Validate password reset token
 * @param string $token
 * @return array|false Returns user data on success, false on failure
 */
function validatePasswordResetToken($token) {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("
            SELECT id, name, username, reset_token_expiry 
            FROM users 
            WHERE reset_token = ? AND reset_token_expiry > NOW()
        ");
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        
        return $user ?: false;
    } catch (PDOException $e) {
        error_log("Validate reset token error: " . $e->getMessage());
        return false;
    }
}

/**
 * Reset user password
 * @param int $userId
 * @param string $newPassword
 * @return bool
 */
function resetUserPassword($userId, $newPassword) {
    $pdo = getDBConnection();
    
    try {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update password (and clear reset token if exists)
        $stmt = $pdo->prepare("
            UPDATE users 
            SET password = ?, reset_token = NULL, reset_token_expiry = NULL 
            WHERE id = ?
        ");
        $stmt->execute([$hashedPassword, $userId]);
        
        return true;
    } catch (PDOException $e) {
        error_log("Reset password error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get user by username or email
 * @param string $username
 * @return array|false
 */
function getUserByUsername($username) {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("SELECT id, name, username, status FROM users WHERE username = ? AND status = 'active'");
        $stmt->execute([$username]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get user by username error: " . $e->getMessage());
        return false;
    }
}

/**
 * Clear expired reset tokens (cleanup function)
 */
function clearExpiredResetTokens() {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET reset_token = NULL, reset_token_expiry = NULL 
            WHERE reset_token_expiry < NOW()
        ");
        $stmt->execute();
    } catch (PDOException $e) {
        error_log("Clear expired tokens error: " . $e->getMessage());
    }
}

