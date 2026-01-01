<?php
/**
 * Role-Based Access Control (RBAC) Middleware
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/auth.php';

/**
 * RBAC Middleware - Check if user has permission to access page
 * @param string|array $allowedRoles
 */
function rbacMiddleware($allowedRoles) {
    // Check if user is logged in
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Please login to access this page.';
        header('Location: ' . getBaseUrl() . 'index.php');
        exit();
    }
    
    // Check session timeout
    if (!checkSessionTimeout()) {
        $_SESSION['error'] = 'Your session has expired. Please login again.';
        header('Location: ' . getBaseUrl() . 'index.php');
        exit();
    }
    
    // Check if user has required role
    if (!hasRole($allowedRoles)) {
        $_SESSION['error'] = 'You do not have permission to access this page.';
        
        // Redirect based on user role
        $role = getCurrentUserRole();
        switch ($role) {
            case 'admin':
                header('Location: ' . getBaseUrl() . 'admin/dashboard.php');
                break;
            case 'staff':
                header('Location: ' . getBaseUrl() . 'staff/dashboard.php');
                break;
            case 'student':
                header('Location: ' . getBaseUrl() . 'student/dashboard.php');
                break;
            default:
                header('Location: ' . getBaseUrl() . 'index.php');
        }
        exit();
    }
}

/**
 * Admin only access
 */
function adminOnly() {
    rbacMiddleware('admin');
}

/**
 * Staff and Admin access
 */
function staffAndAdmin() {
    rbacMiddleware(['staff', 'admin']);
}

/**
 * Student only access
 */
function studentOnly() {
    rbacMiddleware('student');
}

/**
 * All authenticated users
 */
function authenticatedOnly() {
    rbacMiddleware(['admin', 'staff', 'student']);
}

