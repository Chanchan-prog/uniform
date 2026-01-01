<?php
/**
 * Student Header
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../../includes/sidebar.php';
require_once __DIR__ . '/../../includes/system_settings.php';
$currentPage = $currentPage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Student Panel</title>
    <?php 
    $favicon = getSystemSetting('favicon');
    if ($favicon && file_exists(__DIR__ . '/../../uploads/favicons/' . $favicon)): 
    ?>
        <link rel="icon" type="image/x-icon" href="<?php echo getBaseUrl() . 'uploads/favicons/' . htmlspecialchars($favicon); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo getBaseUrl(); ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php renderSidebar($currentPage); ?>
        <div class="main-wrapper">
            <nav class="navbar">
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="navbar-brand">
                    <i class="fas fa-tshirt"></i> Uniform Inventory System
                </div>
                <div class="navbar-user">
                    <div class="user-dropdown">
                        <div class="user-dropdown-toggle" id="userDropdownToggle">
                            <div class="user-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <span class="user-username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </div>
                        <div class="user-dropdown-menu" id="userDropdownMenu">
                            <div class="dropdown-header">
                                <div class="dropdown-user-name"><?php echo htmlspecialchars($_SESSION['name']); ?></div>
                                <div class="dropdown-user-role"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="profile.php" class="dropdown-item">
                                <i class="fas fa-user-circle"></i>
                                <span>My Profile</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="<?php echo getBaseUrl(); ?>logout.php" class="dropdown-item logout-item">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Sign Out</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

