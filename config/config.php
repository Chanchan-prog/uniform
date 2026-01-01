<?php
/**
 * System Configuration
 * School Uniform Inventory Management System
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration
require_once __DIR__ . '/database.php';

// Application settings
define('APP_NAME', 'School Uniform Inventory Management System');
define('APP_VERSION', '1.0.0');

// Security settings
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('CSRF_TOKEN_NAME', 'csrf_token');

// File upload settings
define('UPLOAD_MAX_SIZE', 5242880); // 5MB
define('UPLOAD_DIR', __DIR__ . '/../uploads/');

// Timezone
date_default_timezone_set('Asia/Manila');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Sanitize input to prevent XSS
 * @param string $data
 * @return string
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']) && isset($_SESSION['role']);
}

/**
 * Check if user has specific role
 * @param string|array $roles
 * @return bool
 */
function hasRole($roles) {
    if (!isLoggedIn()) {
        return false;
    }
    
    if (is_array($roles)) {
        return in_array($_SESSION['role'], $roles);
    }
    
    return $_SESSION['role'] === $roles;
}

/**
 * Redirect to login if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . getBaseUrl() . 'index.php');
        exit();
    }
}

/**
 * Redirect if user doesn't have required role
 * @param string|array $requiredRoles
 * @param string $redirectUrl
 */
function requireRole($requiredRoles, $redirectUrl = 'dashboard.php') {
    requireLogin();
    
    if (!hasRole($requiredRoles)) {
        $_SESSION['error'] = 'You do not have permission to access this page.';
        header('Location: ' . getBaseUrl() . $redirectUrl);
        exit();
    }
}

/**
 * Get current user ID
 * @return int|null
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 * @return string|null
 */
function getCurrentUserRole() {
    return $_SESSION['role'] ?? null;
}

/**
 * Get base URL dynamically from server variables
 * Works on any server (Windows, Linux, Ubuntu, etc.)
 * @return string Base URL with trailing slash
 */
function getBaseUrl() {
    // Determine protocol
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    
    // Get host
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Calculate application root path
    // config.php is in /config/ directory, so app root is parent directory
    $configDir = __DIR__; // e.g., /var/www/html/uniform/config or C:\xampp\htdocs\uniform\config
    $appRoot = dirname($configDir); // e.g., /var/www/html/uniform or C:\xampp\htdocs\uniform
    
    // Get document root
    $documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
    
    // Normalize paths for comparison (Windows compatibility)
    $appRootNormalized = str_replace('\\', '/', $appRoot);
    $docRootNormalized = str_replace('\\', '/', $documentRoot);
    
    // Calculate relative path from document root to application root
    if ($documentRoot && strpos($appRootNormalized, $docRootNormalized) === 0) {
        // Application is inside document root
        $relativePath = substr($appRootNormalized, strlen($docRootNormalized));
        $relativePath = trim($relativePath, '/');
        $basePath = $relativePath ? '/' . $relativePath . '/' : '/';
    } else {
        // Fallback: extract from SCRIPT_NAME
        // If SCRIPT_NAME is /uniform/admin/dashboard.php, we want /uniform/
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        if ($scriptName) {
            $scriptPath = dirname($scriptName);
            $scriptPath = trim($scriptPath, '/');
            if ($scriptPath) {
                // Get first directory (application root)
                $parts = explode('/', $scriptPath);
                $basePath = '/' . $parts[0] . '/';
            } else {
                $basePath = '/';
            }
        } else {
            $basePath = '/';
        }
    }
    
    return $protocol . $host . $basePath;
}

