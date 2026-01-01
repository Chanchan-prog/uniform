<?php
/**
 * Authentication Functions
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Authenticate user login
 * @param string $username
 * @param string $password
 * @return array|false Returns user data on success, false on failure
 */
function authenticateUser($username, $password) {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("SELECT id, name, username, password, role, status FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && $user['status'] === 'active') {
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Remove password from return array
                unset($user['password']);
                return $user;
            }
        }
        
        return false;
    } catch (PDOException $e) {
        error_log("Authentication error: " . $e->getMessage());
        return false;
    }
}

/**
 * Login user and create session
 * @param array $userData
 * @return bool
 */
function loginUser($userData) {
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    $_SESSION['user_id'] = $userData['id'];
    $_SESSION['username'] = $userData['username'];
    $_SESSION['name'] = $userData['name'];
    $_SESSION['role'] = $userData['role'];
    $_SESSION['login_time'] = time();
    
    return true;
}

/**
 * Logout user and destroy session
 */
function logoutUser() {
    $_SESSION = array();
    
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    session_destroy();
}

/**
 * Check session timeout
 * @return bool
 */
function checkSessionTimeout() {
    if (isset($_SESSION['login_time'])) {
        if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
            logoutUser();
            return false;
        }
        // Update last activity time
        $_SESSION['login_time'] = time();
    }
    return true;
}

/**
 * Get user by ID
 * @param int $userId
 * @return array|false
 */
function getUserById($userId) {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("SELECT id, name, username, role, status, created_at FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get user error: " . $e->getMessage());
        return false;
    }
}

