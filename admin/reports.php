<?php
/**
 * Admin - Reports
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniforms.php';
require_once __DIR__ . '/../includes/uniform_logs.php';

adminOnly();

$pdo = getDBConnection();

// Get date range
$dateFrom = sanitizeInput($_GET['date_from'] ?? date('Y-m-01'));
$dateTo = sanitizeInput($_GET['date_to'] ?? date('Y-m-d'));

// Get inventory summary
try {
    $stmt = $pdo->query("
        SELECT category, 
               SUM(quantity) as total_quantity,
               COUNT(*) as item_count,
               SUM(quantity * price) as total_value
        FROM uniforms
        GROUP BY category
        ORDER BY total_quantity DESC
    ");
    $inventorySummary = $stmt->fetchAll();
} catch (PDOException $e) {
    $inventorySummary = [];
}

// Get usage statistics
try {
    $stmt = $pdo->prepare("
        SELECT 
            DATE(date_issued) as date,
            COUNT(*) as issue_count,
            SUM(quantity) as total_quantity
        FROM uniform_logs
        WHERE DATE(date_issued) BETWEEN ? AND ?
        GROUP BY DATE(date_issued)
        ORDER BY date DESC
        LIMIT 30
    ");
    $stmt->execute([$dateFrom, $dateTo]);
    $usageStats = $stmt->fetchAll();
} catch (PDOException $e) {
    $usageStats = [];
}

// Get low stock items
try {
    $stmt = $pdo->query("
        SELECT * FROM uniforms
        WHERE quantity < 10 AND status = 'available'
        ORDER BY quantity ASC
        LIMIT 10
    ");
    $lowStock = $stmt->fetchAll();
} catch (PDOException $e) {
    $lowStock = [];
}

$pageTitle = 'Reports';
$currentPage = 'reports';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">Reports & Analytics</h1>
            <p class="page-subtitle">Inventory levels, usage trends, and statistics</p>
        </div>
    </div>
    
    <div style="padding: 0 30px 30px 30px;">
        <div class="content-card">
            <div class="card-header">
                <h2 class="card-title">Date Range Filter</h2>
            </div>
        <form method="GET" action="" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div class="form-group-full">
                <label>Date From</label>
                <input type="date" name="date_from" value="<?php echo htmlspecialchars($dateFrom); ?>" required>
            </div>
            <div class="form-group-full">
                <label>Date To</label>
                <input type="date" name="date_to" value="<?php echo htmlspecialchars($dateTo); ?>" required>
            </div>
            <div class="form-group-full">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">Generate Report</button>
            </div>
        </form>
    </div>
    
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">Inventory Summary by Category</h2>
        </div>
        <?php if (empty($inventorySummary)): ?>
            <div class="empty-state">
                <i class="fas fa-chart-bar"></i>
                <p>No inventory data available.</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Item Count</th>
                            <th>Total Quantity</th>
                            <th>Total Value (₱)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inventorySummary as $summary): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($summary['category']); ?></strong></td>
                                <td><?php echo number_format($summary['item_count']); ?></td>
                                <td><?php echo number_format($summary['total_quantity']); ?></td>
                                <td>₱<?php echo number_format($summary['total_value'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">Low Stock Alert</h2>
        </div>
        <?php if (empty($lowStock)): ?>
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <p>All items have sufficient stock.</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Uniform Name</th>
                            <th>Category</th>
                            <th>Size</th>
                            <th>Current Quantity</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lowStock as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td><?php echo htmlspecialchars($item['category']); ?></td>
                                <td><?php echo htmlspecialchars($item['size']); ?></td>
                                <td><strong style="color: var(--error-red);"><?php echo number_format($item['quantity']); ?></strong></td>
                                <td>
                                    <span class="badge badge-danger">Low Stock</span>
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
            <h2 class="card-title">Usage Statistics (Last 30 Days)</h2>
        </div>
        <?php if (empty($usageStats)): ?>
            <div class="empty-state">
                <i class="fas fa-chart-line"></i>
                <p>No usage data available for the selected period.</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Issues Count</th>
                            <th>Total Quantity Issued</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usageStats as $stat): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($stat['date'])); ?></td>
                                <td><?php echo number_format($stat['issue_count']); ?></td>
                                <td><?php echo number_format($stat['total_quantity']); ?></td>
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

