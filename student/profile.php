<?php
/**
 * Student - Profile Page
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../config/database.php';

// Autoload classes
spl_autoload_register(function ($class) {
    require_once __DIR__ . '/../classes/' . $class . '.php';
});

authenticatedOnly();

$pdo = getDBConnection();
$user = new User($pdo, getCurrentUserId());
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $username = sanitizeInput($_POST['username'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($name) || empty($username)) {
        $error = 'Name and username are required.';
    } else {
        // Check if username is already taken by another user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmt->execute([$username, $user->getId()]);
        if ($stmt->fetch()) {
            $error = 'Username already taken. Please choose another.';
        } else {
            // If changing password, verify current password
            if (!empty($newPassword)) {
                if (empty($currentPassword)) {
                    $error = 'Please enter your current password to change it.';
                } elseif (!$user->verifyPassword($currentPassword)) {
                    $error = 'Current password is incorrect.';
                } elseif (strlen($newPassword) < 6) {
                    $error = 'New password must be at least 6 characters long.';
                } elseif ($newPassword !== $confirmPassword) {
                    $error = 'New passwords do not match.';
                } else {
                    // Update with new password
                    if ($user->updateProfile($name, $username, $newPassword)) {
                        $success = 'Profile updated successfully!';
                        // Update session
                        $_SESSION['name'] = $name;
                        $_SESSION['username'] = $username;
                    } else {
                        $error = 'Failed to update profile.';
                    }
                }
            } else {
                // Update without changing password
                if ($user->updateProfile($name, $username)) {
                    $success = 'Profile updated successfully!';
                    // Update session
                    $_SESSION['name'] = $name;
                    $_SESSION['username'] = $username;
                } else {
                    $error = 'Failed to update profile.';
                }
            }
        }
    }
}

$pageTitle = 'My Profile';
$currentPage = 'profile';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">My Profile</h1>
            <p class="page-subtitle">Manage your account information</p>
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
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user->getName()); ?>" required>
            </div>
            
            <div class="form-group-full">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user->getUsername()); ?>" required>
            </div>
            
            <div class="form-group-full">
                <label for="role">Role</label>
                <input type="text" id="role" value="<?php echo ucfirst($user->getRole()); ?>" disabled style="background: #f5f5f5;">
                <small style="color: #666;">Role cannot be changed</small>
            </div>
            
            <hr style="margin: 30px 0; border: none; border-top: 2px solid #eee;">
            
            <h3 style="margin-bottom: 20px;">Change Password</h3>
            <p style="color: #666; margin-bottom: 20px; font-size: 14px;">Leave password fields blank if you don't want to change your password.</p>
            
            <div class="form-group-full">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password">
                <small style="color: #666;">Required only if changing password</small>
            </div>
            
            <div class="form-group-full">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" autocomplete="new-password" minlength="6">
                <small style="color: #666;">Minimum 6 characters</small>
            </div>
            
            <div class="form-group-full">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" minlength="6">
                <div id="passwordMatch" style="margin-top: 5px; font-size: 12px;"></div>
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-primary">Update Profile</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
// Password match validation
document.addEventListener('DOMContentLoaded', function() {
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    const passwordMatch = document.getElementById('passwordMatch');
    
    if (newPassword && confirmPassword && passwordMatch) {
        function checkPasswordMatch() {
            if (confirmPassword.value === '') {
                passwordMatch.textContent = '';
                confirmPassword.style.borderColor = '';
            } else if (newPassword.value === confirmPassword.value) {
                passwordMatch.textContent = '✓ Passwords match';
                passwordMatch.style.color = '#28A745';
                confirmPassword.style.borderColor = '#28A745';
            } else {
                passwordMatch.textContent = '✗ Passwords do not match';
                passwordMatch.style.color = '#DC3545';
                confirmPassword.style.borderColor = '#DC3545';
            }
        }
        
        newPassword.addEventListener('input', checkPasswordMatch);
        confirmPassword.addEventListener('input', checkPasswordMatch);
    }
});
</script>

        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

