<?php
/**
 * Sidebar Navigation
 * School Uniform Inventory Management System
 */

function renderSidebar($currentPage = '') {
    $role = getCurrentUserRole();
    $baseUrl = getBaseUrl();
    
    // Define menu items based on role
    $menuItems = [];
    
    switch ($role) {
        case 'admin':
            $menuItems = [
                ['title' => 'Dashboard', 'icon' => 'fas fa-home', 'url' => $baseUrl . 'admin/dashboard.php', 'key' => 'dashboard'],
                ['title' => 'Users', 'icon' => 'fas fa-users', 'url' => $baseUrl . 'admin/users.php', 'key' => 'users'],
                ['title' => 'Uniforms', 'icon' => 'fas fa-tshirt', 'url' => $baseUrl . 'admin/uniforms.php', 'key' => 'uniforms'],
                ['title' => 'Manage Images', 'icon' => 'fas fa-images', 'url' => $baseUrl . 'admin/manage_images.php', 'key' => 'images'],
                ['title' => 'Transaction Logs', 'icon' => 'fas fa-clipboard-list', 'url' => $baseUrl . 'admin/uniform_logs.php', 'key' => 'logs'],
                ['title' => 'Reports', 'icon' => 'fas fa-chart-bar', 'url' => $baseUrl . 'admin/reports.php', 'key' => 'reports'],
                ['title' => 'System Settings', 'icon' => 'fas fa-cog', 'url' => $baseUrl . 'admin/system_settings.php', 'key' => 'settings'],
                ['title' => 'Profile', 'icon' => 'fas fa-user-circle', 'url' => $baseUrl . 'admin/profile.php', 'key' => 'profile'],
            ];
            break;
            
        case 'staff':
            $menuItems = [
                ['title' => 'Dashboard', 'icon' => 'fas fa-home', 'url' => $baseUrl . 'staff/dashboard.php', 'key' => 'dashboard'],
                ['title' => 'Uniforms', 'icon' => 'fas fa-tshirt', 'url' => $baseUrl . 'staff/uniforms.php', 'key' => 'uniforms'],
                ['title' => 'Manage Images', 'icon' => 'fas fa-images', 'url' => $baseUrl . 'staff/manage_images.php', 'key' => 'images'],
                ['title' => 'Issue Uniform', 'icon' => 'fas fa-hand-holding', 'url' => $baseUrl . 'staff/issue_uniform.php', 'key' => 'issue'],
                ['title' => 'Return Uniform', 'icon' => 'fas fa-undo', 'url' => $baseUrl . 'staff/return_uniform.php', 'key' => 'return'],
                ['title' => 'My Transactions', 'icon' => 'fas fa-clipboard-list', 'url' => $baseUrl . 'staff/uniform_logs.php', 'key' => 'logs'],
                ['title' => 'Profile', 'icon' => 'fas fa-user-circle', 'url' => $baseUrl . 'staff/profile.php', 'key' => 'profile'],
            ];
            break;
            
        case 'student':
            $menuItems = [
                ['title' => 'Dashboard', 'icon' => 'fas fa-home', 'url' => $baseUrl . 'student/dashboard.php', 'key' => 'dashboard'],
                ['title' => 'Available Uniform', 'icon' => 'fas fa-tshirt', 'url' => $baseUrl . 'student/available_uniforms.php', 'key' => 'available'],
                ['title' => 'Uniform Size', 'icon' => 'fas fa-ruler', 'url' => $baseUrl . 'student/uniform_sizes.php', 'key' => 'sizes'],
                ['title' => 'Profile', 'icon' => 'fas fa-user-circle', 'url' => $baseUrl . 'student/profile.php', 'key' => 'profile'],
            ];
            break;
    }
    
    ?>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-tshirt"></i>
                <span>Uniform System</span>
            </div>
            <button class="sidebar-close" id="sidebarClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="sidebar-nav">
            <ul class="sidebar-menu">
                <?php foreach ($menuItems as $item): ?>
                    <li class="sidebar-item <?php echo ($currentPage === $item['key']) ? 'active' : ''; ?>">
                        <a href="<?php echo htmlspecialchars($item['url']); ?>" class="sidebar-link">
                            <i class="<?php echo htmlspecialchars($item['icon']); ?>"></i>
                            <span><?php echo htmlspecialchars($item['title']); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
    <?php
}

