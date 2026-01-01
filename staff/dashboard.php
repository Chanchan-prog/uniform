<?php
/**
 * Staff Dashboard
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniforms.php';
require_once __DIR__ . '/../includes/uniform_logs.php';

staffAndAdmin();

$pdo = getDBConnection();

// Get statistics
$stats = [
    'total_uniforms' => 0,
    'available_stock' => 0,
    'out_uniforms' => 0,
    'pending_returns' => 0
];

try {
    // Total uniform items
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM uniforms WHERE status = 'available'");
    $stats['total_uniforms'] = $stmt->fetch()['count'];
    
    // Available stock
    $stmt = $pdo->query("SELECT SUM(quantity) as total FROM uniforms WHERE status = 'available'");
    $result = $stmt->fetch();
    $stats['available_stock'] = $result['total'] ?? 0;
    
    // Uniforms currently out
    $stmt = $pdo->query("SELECT SUM(quantity) as total FROM uniform_logs WHERE status = 'out' AND date_returned IS NULL");
    $result = $stmt->fetch();
    $stats['out_uniforms'] = $result['total'] ?? 0;
    
    // Pending returns count
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM uniform_logs WHERE status = 'out' AND date_returned IS NULL");
    $stats['pending_returns'] = $stmt->fetch()['count'];
} catch (PDOException $e) {
    error_log("Dashboard stats error: " . $e->getMessage());
}

// Get recent transactions
$recentLogs = getUniformLogs(['limit' => 10]);

$pageTitle = 'Staff Dashboard';
$currentPage = 'dashboard';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">Staff Dashboard</h1>
            <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
        </div>
        
        <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Available Uniform Items</div>
            <div class="stat-value"><?php echo number_format($stats['total_uniforms']); ?></div>
        </div>
        <div class="stat-card success">
            <div class="stat-label">Total Stock Available</div>
            <div class="stat-value"><?php echo number_format($stats['available_stock']); ?></div>
        </div>
        <div class="stat-card warning">
            <div class="stat-label">Uniforms Currently Out</div>
            <div class="stat-value"><?php echo number_format($stats['out_uniforms']); ?></div>
        </div>
        <div class="stat-card danger">
            <div class="stat-label">Pending Returns</div>
            <div class="stat-value"><?php echo number_format($stats['pending_returns']); ?></div>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">Recent Transactions</h2>
            <a href="uniform_logs.php" class="btn btn-primary">View All</a>
        </div>
        
        <?php if (empty($recentLogs)): ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <p>No transactions yet.</p>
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
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">Quick Actions</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <a href="uniforms.php" class="btn btn-primary">Manage Uniforms</a>
            <a href="issue_uniform.php" class="btn btn-primary">Issue Uniform</a>
            <a href="return_uniform.php" class="btn btn-primary">Return Uniform</a>
            <a href="uniform_logs.php" class="btn btn-primary">View Logs</a>
        </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

