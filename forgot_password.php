<?php
/**
 * Forgot Password Page
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/password_reset.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/system_settings.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = getCurrentUserRole();
    switch ($role) {
        case 'admin':
            header('Location: ' . getBaseUrl() . 'admin/dashboard.php');
            break;
        case 'staff':
            header('Location: ' . getBaseUrl() . 'staff/dashboard.php');
            break;
        case 'student':
            header('Location: ' . getBaseUrl() . 'student/dashboard.php');
            break;
    }
    exit();
}

$error = '';
$success = '';
$showPasswordForm = false;
$user = null;
$username = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if this is password reset submission
    if (isset($_POST['reset_password'])) {
        // Password reset form submitted
        $username = sanitizeInput($_POST['username'] ?? '');
        $newPassword = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $captcha_answer = $_POST['captcha_answer'] ?? '';
        $captcha_value = $_POST['captcha_value'] ?? '';
        
        // Verify username exists in database
        if (empty($username)) {
            $error = 'Username is required.';
            $showPasswordForm = false;
        } else {
            // Get user from database to verify username exists
            $user = getUserByUsername($username);
            
            if (!$user) {
                $error = 'Username not found in database. Please verify and try again.';
                $showPasswordForm = false;
            } else {
                // Validate captcha
                if (empty($captcha_answer) || (int)$captcha_answer !== (int)$captcha_value) {
                    $error = 'Invalid captcha answer. Please try again.';
                    $showPasswordForm = true;
                } elseif (empty($newPassword) || empty($confirmPassword)) {
                    $error = 'Please fill in all fields.';
                    $showPasswordForm = true;
                } elseif (strlen($newPassword) < 6) {
                    $error = 'Password must be at least 6 characters long.';
                    $showPasswordForm = true;
                } elseif ($newPassword !== $confirmPassword) {
                    $error = 'Passwords do not match.';
                    $showPasswordForm = true;
                } else {
                    // Reset password - verify user exists in database before resetting
                    $userId = $user['id'];
                    if (resetUserPassword($userId, $newPassword)) {
                        $success = 'Password has been reset successfully! You can now login with your new password.';
                        $showPasswordForm = false;
                        $user = null;
                        $username = '';
                    } else {
                        $error = 'Failed to reset password. Please try again.';
                        $showPasswordForm = true;
                    }
                }
            }
        }
    } else {
        // Username check form submitted
        $username = sanitizeInput($_POST['username'] ?? '');
        $captcha_answer = $_POST['captcha_answer'] ?? '';
        $captcha_value = $_POST['captcha_value'] ?? '';
        
        if (empty($username)) {
            $error = 'Please enter your username.';
        } elseif (empty($captcha_answer) || (int)$captcha_answer !== (int)$captcha_value) {
            $error = 'Invalid captcha answer. Please try again.';
        } else {
            // Check username against database
            $user = getUserByUsername($username);
            
            if ($user) {
                // Username exists in database - show password reset form
                $showPasswordForm = true;
            } else {
                // Username not found in database
                $error = 'Username not found in database. Please check and try again.';
                $showPasswordForm = false;
            }
        }
    }
}

// Generate captcha for security
$num1 = rand(10, 99);
$num2 = rand(1, 9);
$captcha_sum = $num1 + $num2;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - School Uniform Inventory Management System</title>
    <?php 
    $favicon = getSystemSetting('favicon');
    if ($favicon && file_exists(__DIR__ . '/uploads/favicons/' . $favicon)): 
    ?>
        <link rel="icon" type="image/x-icon" href="<?php echo getBaseUrl() . 'uploads/favicons/' . htmlspecialchars($favicon); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <div class="logo-section">
                <div class="college-logo">
                    <div class="logo-circle">
                        <div class="logo-inner">
                            <div class="logo-sun"></div>
                            <div class="logo-gear"></div>
                            <div class="logo-book"></div>
                        </div>
                        <div class="logo-wreath"></div>
                        <div class="logo-text-top">CAGAYAN DE ORO COLLEGE</div>
                        <div class="logo-text-bottom">PRO DEO ET HUMANITATE</div>
                        <div class="logo-year">1948</div>
                    </div>
                </div>
                <h1 class="college-name">Cagayan De Oro College</h1>
                <p class="college-address">Max Suniel St. Carmen, Cagayan de Oro City, Misamis Oriental, Philippines 9000</p>
                <div class="dpo-badge">
                    <div class="badge-shape">
                        <div class="badge-qr"></div>
                        <div class="badge-text">DPO/DPS REGISTERED</div>
                    </div>
                </div>
            </div>
            <div class="geometric-bg">
                <div class="bg-shape shape-1"></div>
                <div class="bg-shape shape-2"></div>
                <div class="bg-shape shape-3"></div>
            </div>
        </div>
        
        <div class="login-right">
            <div class="phinma-header">
                <div class="phinma-logo">
                    <div class="phinma-circle">
                        <div class="phinma-segment seg-1"></div>
                        <div class="phinma-segment seg-2"></div>
                        <div class="phinma-segment seg-3"></div>
                    </div>
                </div>
                <div class="phinma-text">
                    <h2>PHINMA EDUCATION</h2>
                    <p>MAKING LIVES BETTER THROUGH EDUCATION</p>
                </div>
            </div>
            
            <div class="login-form-container">
                <h2 class="form-title"><?php echo $showPasswordForm ? 'Reset Password' : 'Forgot Password'; ?></h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="index.php" class="btn btn-primary">Go to Login</a>
                    </div>
                <?php elseif ($showPasswordForm && $user): ?>
                    <p style="margin-bottom: 20px; color: #666;">Hello <strong><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></strong> (<?php echo htmlspecialchars($user['username']); ?>), please enter your new password below.</p>
                    
                    <form method="POST" action="" id="resetPasswordForm">
                        <input type="hidden" name="reset_password" value="1">
                        <input type="hidden" name="username" value="<?php echo htmlspecialchars($user['username']); ?>">
                        
                        <div class="form-group">
                            <label for="password">* New Password</label>
                            <div class="input-wrapper">
                                <input type="password" id="password" name="password" placeholder="Enter New Password" required autocomplete="new-password" minlength="6">
                                <i class="fas fa-lock input-icon"></i>
                            </div>
                            <small style="color: #666; font-size: 12px;">Minimum 6 characters</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">* Confirm New Password</label>
                            <div class="input-wrapper">
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm New Password" required autocomplete="new-password" minlength="6">
                                <i class="fas fa-lock input-icon"></i>
                            </div>
                            <div id="passwordMatch" style="margin-top: 5px; font-size: 12px;"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="captcha">Security Captcha</label>
                            <div class="captcha-wrapper">
                                <div class="captcha-display">
                                    <span id="captchaQuestion"><?php echo $num1; ?> + <?php echo $num2; ?> =</span>
                                    <input type="hidden" name="captcha_value" id="captcha_value" value="<?php echo $captcha_sum; ?>">
                                    <input type="number" id="captcha_answer" name="captcha_answer" placeholder="?" required>
                                    <button type="button" class="captcha-refresh" id="refreshCaptcha" title="Refresh Captcha">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                                <div id="captchaFeedback" class="captcha-feedback"></div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-signin">
                            Reset Password
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <form method="POST" action="" id="forgotPasswordForm">
                        <div class="form-group">
                            <label for="username">* Username</label>
                            <div class="input-wrapper">
                                <input type="text" id="username" name="username" placeholder="Enter Username" required autocomplete="username" value="<?php echo htmlspecialchars($username); ?>">
                                <i class="fas fa-user input-icon"></i>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="captcha">Security Captcha</label>
                            <div class="captcha-wrapper">
                                <div class="captcha-display">
                                    <span id="captchaQuestion"><?php echo $num1; ?> + <?php echo $num2; ?> =</span>
                                    <input type="hidden" name="captcha_value" id="captcha_value" value="<?php echo $captcha_sum; ?>">
                                    <input type="number" id="captcha_answer" name="captcha_answer" placeholder="?" required>
                                    <button type="button" class="captcha-refresh" id="refreshCaptcha" title="Refresh Captcha">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                                <div id="captchaFeedback" class="captcha-feedback"></div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-signin">
                            Verify Username
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                <?php endif; ?>
                
                <a href="index.php" class="forgot-password">
                    <i class="fas fa-arrow-left"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
    
    <script src="assets/js/login.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Captcha validation
            const captchaAnswer = document.getElementById('captcha_answer');
            const captchaValue = document.getElementById('captcha_value');
            const captchaFeedback = document.getElementById('captchaFeedback');
            
            if (captchaAnswer && captchaValue && captchaFeedback) {
                captchaAnswer.addEventListener('input', function() {
                    const answer = parseInt(this.value);
                    const correct = parseInt(captchaValue.value);
                    
                    if (this.value === '') {
                        captchaFeedback.textContent = '';
                        captchaFeedback.className = 'captcha-feedback';
                        this.style.borderColor = '';
                    } else if (answer === correct) {
                        captchaFeedback.textContent = '✓ Correct';
                        captchaFeedback.className = 'captcha-feedback captcha-correct';
                        this.style.borderColor = '#28A745';
                    } else {
                        captchaFeedback.textContent = '✗ Incorrect';
                        captchaFeedback.className = 'captcha-feedback captcha-incorrect';
                        this.style.borderColor = '#DC3545';
                    }
                });
            }
            
            // Password match validation (for reset form)
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            const passwordMatch = document.getElementById('passwordMatch');
            
            if (password && confirmPassword && passwordMatch) {
                function checkPasswordMatch() {
                    if (confirmPassword.value === '') {
                        passwordMatch.textContent = '';
                        confirmPassword.style.borderColor = '';
                    } else if (password.value === confirmPassword.value) {
                        passwordMatch.textContent = '✓ Passwords match';
                        passwordMatch.style.color = '#28A745';
                        confirmPassword.style.borderColor = '#28A745';
                    } else {
                        passwordMatch.textContent = '✗ Passwords do not match';
                        passwordMatch.style.color = '#DC3545';
                        confirmPassword.style.borderColor = '#DC3545';
                    }
                }
                
                password.addEventListener('input', checkPasswordMatch);
                confirmPassword.addEventListener('input', checkPasswordMatch);
            }
        });
    </script>
</body>
</html>

