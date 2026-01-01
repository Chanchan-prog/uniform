<?php
/**
 * Student Dashboard
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniforms.php';
require_once __DIR__ . '/../includes/uniform_logs.php';

studentOnly();

$pdo = getDBConnection();
$studentId = getCurrentUserId();

// Get statistics
$stats = [
    'total_issued' => 0,
    'currently_out' => 0,
    'total_returned' => 0,
    'available_items' => 0
];

try {
    // Total uniforms issued
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM uniform_logs WHERE student_id = ?");
    $stmt->execute([$studentId]);
    $stats['total_issued'] = $stmt->fetch()['count'];
    
    // Currently out (not returned)
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM uniform_logs WHERE student_id = ? AND status = 'out' AND date_returned IS NULL");
    $stmt->execute([$studentId]);
    $stats['currently_out'] = $stmt->fetch()['count'];
    
    // Total returned
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM uniform_logs WHERE student_id = ? AND status = 'in' AND date_returned IS NOT NULL");
    $stmt->execute([$studentId]);
    $stats['total_returned'] = $stmt->fetch()['count'];
    
    // Available uniform items
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM uniforms WHERE status = 'available' AND quantity > 0");
    $stats['available_items'] = $stmt->fetch()['count'];
} catch (PDOException $e) {
    error_log("Dashboard stats error: " . $e->getMessage());
}

// Get currently issued uniforms (not returned)
$currentlyOut = [];
try {
    $stmt = $pdo->prepare("
        SELECT ul.*, 
               un.name as uniform_name,
               un.category as uniform_category,
               un.size as uniform_size,
               un.image as uniform_image
        FROM uniform_logs ul
        JOIN uniforms un ON ul.uniform_id = un.id
        WHERE ul.student_id = ? AND ul.status = 'out' AND ul.date_returned IS NULL
        ORDER BY ul.date_issued DESC
    ");
    $stmt->execute([$studentId]);
    $currentlyOut = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Currently out error: " . $e->getMessage());
}

// Get recent transactions (last 5)
$recentLogs = [];
try {
    $stmt = $pdo->prepare("
        SELECT ul.*, 
               un.name as uniform_name,
               un.size as uniform_size,
               u.name as staff_name
        FROM uniform_logs ul
        JOIN uniforms un ON ul.uniform_id = un.id
        LEFT JOIN users u ON ul.staff_id = u.id
        WHERE ul.student_id = ?
        ORDER BY ul.date_issued DESC
        LIMIT 5
    ");
    $stmt->execute([$studentId]);
    $recentLogs = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Recent logs error: " . $e->getMessage());
}

$pageTitle = 'Student Dashboard';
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
                    <span class="stat-card-title">Total Issued | Summary</span>
                </div>
                <div class="stat-card-body">
                    <div class="stat-icon users-icon">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($stats['total_issued']); ?></div>
                </div>
            </div>
            <div class="stat-card warning">
                <div class="stat-card-header">
                    <span class="stat-card-title">Currently Out | Summary</span>
                </div>
                <div class="stat-card-body">
                    <div class="stat-icon out-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($stats['currently_out']); ?></div>
                </div>
            </div>
            <div class="stat-card success">
                <div class="stat-card-header">
                    <span class="stat-card-title">Total Returned | Summary</span>
                </div>
                <div class="stat-card-body">
                    <div class="stat-icon uniform-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($stats['total_returned']); ?></div>
                </div>
            </div>
            <div class="stat-card info">
                <div class="stat-card-header">
                    <span class="stat-card-title">Available Items | Summary</span>
                </div>
                <div class="stat-card-body">
                    <div class="stat-icon stock-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($stats['available_items']); ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <div style="padding: 0 30px 30px 30px;">
        <div class="content-card">
            <div class="card-header">
                <h2 class="card-title">Currently Issued Uniforms</h2>
            </div>
            
            <?php if (empty($currentlyOut)): ?>
                <div class="empty-state">
                    <i class="fas fa-tshirt"></i>
                    <p>You don't have any uniforms currently issued.</p>
                </div>
            <?php else: ?>
                <div class="uniforms-grid" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
                    <?php foreach ($currentlyOut as $uniform): ?>
                        <div class="uniform-card">
                            <?php if ($uniform['uniform_image']): ?>
                                <div class="uniform-image">
                                    <img src="<?php echo getBaseUrl() . 'uploads/uniforms/' . htmlspecialchars($uniform['uniform_image']); ?>" 
                                         alt="<?php echo htmlspecialchars($uniform['uniform_name']); ?>"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="placeholder" style="display: none;">
                                        <i class="fas fa-tshirt"></i>
                                        <span>No Image</span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="uniform-image">
                                    <div class="placeholder">
                                        <i class="fas fa-tshirt"></i>
                                        <span>No Image</span>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="uniform-info">
                                <h3 class="uniform-name"><?php echo htmlspecialchars($uniform['uniform_name']); ?></h3>
                                <div class="uniform-details">
                                    <span class="uniform-category"><?php echo htmlspecialchars($uniform['uniform_category']); ?></span>
                                    <span class="uniform-size">Size: <?php echo htmlspecialchars($uniform['uniform_size']); ?></span>
                                </div>
                                <div class="uniform-stock">
                                    <span class="stock-label">Quantity:</span>
                                    <span class="stock-quantity in-stock"><?php echo $uniform['quantity']; ?></span>
                                </div>
                                <div style="margin-top: 10px; font-size: 12px; color: #666;">
                                    <i class="fas fa-calendar"></i> Issued: <?php echo date('M d, Y', strtotime($uniform['date_issued'])); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="content-card">
            <div class="card-header">
                <h2 class="card-title">Recent Transactions</h2>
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
                                <th>Uniform</th>
                                <th>Size</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Issued By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentLogs as $log): ?>
                                <tr>
                                    <td><?php echo date('M d, Y H:i', strtotime($log['date_issued'])); ?></td>
                                    <td><?php echo htmlspecialchars($log['uniform_name']); ?></td>
                                    <td><?php echo htmlspecialchars($log['uniform_size']); ?></td>
                                    <td><?php echo $log['quantity']; ?></td>
                                    <td>
                                        <span class="badge <?php echo $log['status'] === 'out' ? 'badge-warning' : 'badge-success'; ?>">
                                            <?php echo strtoupper($log['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($log['staff_name'] ?? 'N/A'); ?></td>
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
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; padding: 20px;">
                <a href="<?php echo getBaseUrl(); ?>student/available_uniforms.php" class="btn btn-primary" style="text-align: center; padding: 15px;">
                    <i class="fas fa-tshirt"></i><br>
                    <span>Browse Available Uniforms</span>
                </a>
                <a href="<?php echo getBaseUrl(); ?>student/uniform_sizes.php" class="btn btn-primary" style="text-align: center; padding: 15px;">
                    <i class="fas fa-ruler"></i><br>
                    <span>View Uniform Sizes</span>
                </a>
                <a href="<?php echo getBaseUrl(); ?>student/profile.php" class="btn btn-secondary" style="text-align: center; padding: 15px;">
                    <i class="fas fa-user-circle"></i><br>
                    <span>My Profile</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

