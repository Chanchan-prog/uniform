<?php
/**
 * Admin - Uniform Logs (Out/In Tracking)
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniform_logs.php';

adminOnly();

$pdo = getDBConnection();

// Get filters
$filters = [
    'status' => sanitizeInput($_GET['status'] ?? ''),
    'date_from' => sanitizeInput($_GET['date_from'] ?? ''),
    'date_to' => sanitizeInput($_GET['date_to'] ?? '')
];

// Get all logs
$logs = getUniformLogs($filters);

// Get statistics
$stats = [
    'total_out' => 0,
    'total_in' => 0,
    'currently_out' => 0
];

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM uniform_logs WHERE status = 'out'");
    $stats['total_out'] = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM uniform_logs WHERE status = 'in'");
    $stats['total_in'] = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM uniform_logs WHERE status = 'out' AND date_returned IS NULL");
    $stats['currently_out'] = $stmt->fetch()['count'];
} catch (PDOException $e) {
    error_log("Stats error: " . $e->getMessage());
}

$pageTitle = 'Uniform Logs';
$currentPage = 'logs';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">Uniform Transaction Logs</h1>
            <p class="page-subtitle">Track all uniform issues and returns</p>
        </div>
        
        <div class="stats-grid">
        <div class="stat-card warning">
            <div class="stat-label">Total Issues (Out)</div>
            <div class="stat-value"><?php echo number_format($stats['total_out']); ?></div>
        </div>
        <div class="stat-card success">
            <div class="stat-label">Total Returns (In)</div>
            <div class="stat-value"><?php echo number_format($stats['total_in']); ?></div>
        </div>
        <div class="stat-card danger">
            <div class="stat-label">Currently Out</div>
            <div class="stat-value"><?php echo number_format($stats['currently_out']); ?></div>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">Transaction History</h2>
        </div>
        
        <!-- Filters -->
        <form method="GET" action="" style="margin-bottom: 20px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div class="form-group-full">
                <label>Status</label>
                <select name="status">
                    <option value="">All Status</option>
                    <option value="out" <?php echo $filters['status'] === 'out' ? 'selected' : ''; ?>>Out</option>
                    <option value="in" <?php echo $filters['status'] === 'in' ? 'selected' : ''; ?>>In</option>
                </select>
            </div>
            <div class="form-group-full">
                <label>Date From</label>
                <input type="date" name="date_from" value="<?php echo htmlspecialchars($filters['date_from']); ?>">
            </div>
            <div class="form-group-full">
                <label>Date To</label>
                <input type="date" name="date_to" value="<?php echo htmlspecialchars($filters['date_to']); ?>">
            </div>
            <div class="form-group-full">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="uniform_logs.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>
        
        <?php if (empty($logs)): ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <p>No transaction logs found.</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date Issued</th>
                            <th>Student</th>
                            <th>Uniform</th>
                            <th>Size</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Date Returned</th>
                            <th>Staff</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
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
                                <td><?php echo $log['date_returned'] ? date('M d, Y H:i', strtotime($log['date_returned'])) : '-'; ?></td>
                                <td><?php echo htmlspecialchars($log['staff_name']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

