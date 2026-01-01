<?php
/**
 * Staff - Return Uniform (In)
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniform_logs.php';

staffAndAdmin();

$pdo = getDBConnection();
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $logId = (int)($_POST['log_id'] ?? 0);
    $notes = sanitizeInput($_POST['notes'] ?? '');
    
    if ($logId) {
        if (returnUniform($logId, getCurrentUserId(), $notes)) {
            $success = 'Uniform returned successfully!';
        } else {
            $error = 'Failed to return uniform. It may have already been returned.';
        }
    } else {
        $error = 'Please select a transaction.';
    }
}

// Get uniforms currently out
$uniformsOut = getUniformsOut();

$pageTitle = 'Return Uniform';
$currentPage = 'return';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">Return Uniform (In)</h1>
            <p class="page-subtitle">Mark uniforms as returned by students</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
    </div>
    
    <div style="padding: 0 30px 30px 30px;">
        <div class="content-card">
        <?php if (empty($uniformsOut)): ?>
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <p>No uniforms currently out. All uniforms have been returned.</p>
            </div>
        <?php else: ?>
            <form method="POST" action="">
                <div class="form-group-full">
                    <label for="log_id">Select Transaction to Return *</label>
                    <select id="log_id" name="log_id" required>
                        <option value="">Select Transaction</option>
                        <?php foreach ($uniformsOut as $log): ?>
                            <option value="<?php echo $log['id']; ?>">
                                <?php echo htmlspecialchars($log['student_name'] . ' - ' . $log['uniform_name'] . ' (' . $log['uniform_size'] . ') x' . $log['quantity'] . ' - Issued: ' . date('M d, Y', strtotime($log['date_issued']))); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group-full">
                    <label for="notes">Return Notes</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Optional notes about the return"></textarea>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" class="btn btn-success">Mark as Returned</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
    
    <?php if (!empty($uniformsOut)): ?>
        <div class="content-card">
            <div class="card-header">
                <h2 class="card-title">Uniforms Currently Out</h2>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date Issued</th>
                            <th>Student</th>
                            <th>Uniform</th>
                            <th>Size</th>
                            <th>Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($uniformsOut as $log): ?>
                            <tr>
                                <td><?php echo date('M d, Y H:i', strtotime($log['date_issued'])); ?></td>
                                <td><?php echo htmlspecialchars($log['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($log['uniform_name']); ?></td>
                                <td><?php echo htmlspecialchars($log['uniform_size']); ?></td>
                                <td><?php echo $log['quantity']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

