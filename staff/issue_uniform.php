<?php
/**
 * Staff - Issue Uniform (Out)
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniforms.php';
require_once __DIR__ . '/../includes/uniform_logs.php';

staffAndAdmin();

$pdo = getDBConnection();
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int)($_POST['student_id'] ?? 0);
    $uniformId = (int)($_POST['uniform_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $notes = sanitizeInput($_POST['notes'] ?? '');
    
    if ($studentId && $uniformId && $quantity > 0) {
        $data = [
            'student_id' => $studentId,
            'uniform_id' => $uniformId,
            'quantity' => $quantity,
            'staff_id' => getCurrentUserId(),
            'notes' => $notes
        ];
        
        $logId = issueUniform($data);
        
        if ($logId) {
            $success = 'Uniform issued successfully!';
            // Clear form
            $_POST = [];
        } else {
            $error = 'Failed to issue uniform. Check if uniform has sufficient stock.';
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}

// Get all students
try {
    $stmt = $pdo->query("SELECT id, name, username FROM users WHERE role = 'student' AND status = 'active' ORDER BY name");
    $students = $stmt->fetchAll();
} catch (PDOException $e) {
    $students = [];
}

// Get available uniforms
$uniforms = getAllUniforms(['status' => 'available']);

$pageTitle = 'Issue Uniform';
$currentPage = 'issue';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">Issue Uniform (Out)</h1>
            <p class="page-subtitle">Issue uniforms to students</p>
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
        <form method="POST" action="">
            <div class="form-group-full">
                <label for="student_id">Student *</label>
                <select id="student_id" name="student_id" required>
                    <option value="">Select Student</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?php echo $student['id']; ?>" <?php echo (isset($_POST['student_id']) && $_POST['student_id'] == $student['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($student['name'] . ' (' . $student['username'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group-full">
                <label for="uniform_id">Uniform *</label>
                <select id="uniform_id" name="uniform_id" required>
                    <option value="">Select Uniform</option>
                    <?php foreach ($uniforms as $uniform): ?>
                        <option value="<?php echo $uniform['id']; ?>" data-quantity="<?php echo $uniform['quantity']; ?>" <?php echo (isset($_POST['uniform_id']) && $_POST['uniform_id'] == $uniform['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($uniform['name'] . ' - ' . $uniform['category'] . ' (' . $uniform['size'] . ') - Stock: ' . $uniform['quantity']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small id="stockInfo" style="color: #666; font-size: 12px; margin-top: 5px; display: block;"></small>
            </div>
            
            <div class="form-group-full">
                <label for="quantity">Quantity *</label>
                <input type="number" id="quantity" name="quantity" min="1" required value="<?php echo htmlspecialchars($_POST['quantity'] ?? '1'); ?>">
            </div>
            
            <div class="form-group-full">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Optional notes about this transaction"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-primary">Issue Uniform</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('uniform_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const quantity = selected.getAttribute('data-quantity');
    const stockInfo = document.getElementById('stockInfo');
    
    if (quantity !== null) {
        stockInfo.textContent = 'Available Stock: ' + quantity;
        stockInfo.style.color = parseInt(quantity) < 10 ? '#DC3545' : '#666';
        
        const quantityInput = document.getElementById('quantity');
        quantityInput.setAttribute('max', quantity);
    } else {
        stockInfo.textContent = '';
    }
});

// Trigger on page load if uniform is already selected
if (document.getElementById('uniform_id').value) {
    document.getElementById('uniform_id').dispatchEvent(new Event('change'));
}
</script>

        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

