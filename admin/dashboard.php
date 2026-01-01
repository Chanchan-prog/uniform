<?php
/**
 * Admin Dashboard
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniforms.php';

// Admin only access
adminOnly();

$pdo = getDBConnection();

// Get statistics
$stats = [
    'total_users' => 0,
    'total_uniforms' => 0,
    'total_stock' => 0,
    'out_uniforms' => 0
];

try {
    // Total users
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $stats['total_users'] = $stmt->fetch()['count'];
    
    // Total uniform items
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM uniforms");
    $stats['total_uniforms'] = $stmt->fetch()['count'];
    
    // Total stock quantity
    $stmt = $pdo->query("SELECT SUM(quantity) as total FROM uniforms");
    $result = $stmt->fetch();
    $stats['total_stock'] = $result['total'] ?? 0;
    
    // Uniforms currently out
    $stmt = $pdo->query("SELECT SUM(quantity) as total FROM uniform_logs WHERE status = 'out' AND date_returned IS NULL");
    $result = $stmt->fetch();
    $stats['out_uniforms'] = $result['total'] ?? 0;
} catch (PDOException $e) {
    error_log("Dashboard stats error: " . $e->getMessage());
}

// Get recent uniform logs
$recentLogs = [];
try {
    $stmt = $pdo->prepare("
        SELECT ul.*, 
               u1.name as student_name, 
               u2.name as staff_name,
               un.name as uniform_name,
               un.size as uniform_size
        FROM uniform_logs ul
        JOIN users u1 ON ul.student_id = u1.id
        JOIN users u2 ON ul.staff_id = u2.id
        JOIN uniforms un ON ul.uniform_id = un.id
        ORDER BY ul.created_at DESC
        LIMIT 10
    ");
    $stmt->execute();
    $recentLogs = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Recent logs error: " . $e->getMessage());
}

$pageTitle = 'Admin Dashboard';
$currentPage = 'dashboard';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">Dashboard</h1>
            <div class="breadcrumb">Home / Dashboard</div>
        </div>
        
        <div class="welcome-banner">
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-header">
                    <span class="stat-card-title">Total Users | Summary</span>
                </div>
                <div class="stat-card-body">
                    <div class="stat-icon users-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($stats['total_users']); ?></div>
                </div>
            </div>
            <div class="stat-card success">
                <div class="stat-card-header">
                    <span class="stat-card-title">Total Uniform Items | Summary</span>
                </div>
                <div class="stat-card-body">
                    <div class="stat-icon uniform-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($stats['total_uniforms']); ?></div>
                </div>
            </div>
            <div class="stat-card warning">
                <div class="stat-card-header">
                    <span class="stat-card-title">Total Stock Quantity | Summary</span>
                </div>
                <div class="stat-card-body">
                    <div class="stat-icon stock-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($stats['total_stock']); ?></div>
                </div>
            </div>
            <div class="stat-card danger">
                <div class="stat-card-header">
                    <span class="stat-card-title">Uniforms Currently Out | Summary</span>
                </div>
                <div class="stat-card-body">
                    <div class="stat-icon out-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($stats['out_uniforms']); ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <div style="padding: 0 30px 30px 30px;">
        <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">Recent Uniform Transactions</h2>
        </div>
        
        <?php if (empty($recentLogs)): ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <p>No uniform transactions yet.</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Student</th>
                            <th>Uniform</th>
                            <th>Size</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Staff</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentLogs as $log): ?>
                            <tr>
                                <td><?php echo date('M d, Y H:i', strtotime($log['date_issued'])); ?></td>
                                <td><?php echo htmlspecialchars($log['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($log['uniform_name']); ?></td>
                                <td><?php echo htmlspecialchars($log['uniform_size']); ?></td>
                                <td><?php echo $log['quantity']; ?></td>
                                <td>
                                    <span class="badge <?php echo $log['status'] === 'out' ? 'badge-warning' : 'badge-success'; ?>">
                                        <?php echo strtoupper($log['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($log['staff_name']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <a href="uniform_logs.php" class="btn btn-primary">
                    <i class="fas fa-list"></i> View All Logs
                </a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

