<?php
/**
 * Logout Page
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

logoutUser();

header('Location: ' . getBaseUrl() . 'index.php?logout=success');
exit();

