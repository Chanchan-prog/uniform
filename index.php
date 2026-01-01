<?php
/**
 * Login Page
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/config/config.php';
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

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $captcha_answer = $_POST['captcha_answer'] ?? '';
    $captcha_value = $_POST['captcha_value'] ?? '';
    
    // Validate captcha
    if (empty($captcha_answer) || (int)$captcha_answer !== (int)$captcha_value) {
        $error = 'Invalid captcha answer. Please try again.';
    } elseif (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $user = authenticateUser($username, $password);
        
        if ($user) {
            loginUser($user);
            
            // Redirect based on role
            switch ($user['role']) {
                case 'admin':
                    header('Location: ' . getBaseUrl() . 'admin/dashboard.php');
                    break;
                case 'staff':
                    header('Location: ' . getBaseUrl() . 'staff/dashboard.php');
                    break;
                case 'student':
                    header('Location: ' . getBaseUrl() . 'student/dashboard.php');
                    break;
                default:
                    $error = 'Invalid user role.';
            }
            exit();
        } else {
            $error = 'Invalid username or password.';
        }
    }
}

// Generate captcha
$num1 = rand(10, 99);
$num2 = rand(1, 9);
$captcha_sum = $num1 + $num2;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - School Uniform Inventory Management System</title>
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
                    <?php 
                    $schoolMotto = getSystemSetting('school_motto', 'PRO DEO ET HUMANITATE');
                    $schoolFounded = getSystemSetting('school_founded', '1948');
                    $schoolName = getSystemSetting('school_name', 'Cagayan De Oro College');
                    $schoolAddress = getSystemSetting('school_address', 'Max Suniel St. Carmen, Cagayan de Oro City, Misamis Oriental, Philippines 9000');
                    $schoolLogo = getSystemSetting('school_logo');
                    ?>
                    <?php if ($schoolLogo && file_exists(__DIR__ . '/uploads/logos/' . $schoolLogo)): ?>
                        <img src="<?php echo getBaseUrl() . 'uploads/logos/' . htmlspecialchars($schoolLogo); ?>" 
                             alt="School Logo" 
                             class="school-logo-image"
                             style="max-width: 250px; max-height: 250px; object-fit: contain; display: block; margin: 0 auto 20px;">
                    <?php else: ?>
                        <div class="logo-circle">
                            <div class="logo-inner">
                                <div class="logo-sun"></div>
                                <div class="logo-gear"></div>
                                <div class="logo-book"></div>
                            </div>
                            <div class="logo-wreath"></div>
                            <div class="logo-text-top"><?php echo strtoupper($schoolName); ?></div>
                            <div class="logo-text-bottom"><?php echo htmlspecialchars($schoolMotto); ?></div>
                            <div class="logo-year"><?php echo htmlspecialchars($schoolFounded); ?></div>
                        </div>
                    <?php endif; ?>
                </div>
                <h1 class="college-name"><?php echo htmlspecialchars($schoolName); ?></h1>
                <p class="college-address"><?php echo htmlspecialchars($schoolAddress); ?></p>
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
                    <?php 
                    $orgName = getSystemSetting('organization_name', 'PHINMA EDUCATION');
                    $orgTagline = getSystemSetting('organization_tagline', 'MAKING LIVES BETTER THROUGH EDUCATION');
                    ?>
                    <h2><?php echo htmlspecialchars($orgName); ?></h2>
                    <p><?php echo htmlspecialchars($orgTagline); ?></p>
                </div>
            </div>
            
            <div class="login-form-container">
                <h2 class="form-title">Sign In</h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" id="loginForm">
                    <div class="form-group">
                        <label for="username">* Username</label>
                        <div class="input-wrapper">
                            <input type="text" id="username" name="username" placeholder="Enter Username" required autocomplete="username">
                            <i class="fas fa-user input-icon"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">* Password</label>
                        <div class="input-wrapper">
                            <input type="password" id="password" name="password" placeholder="Enter Password" required autocomplete="current-password">
                            <i class="fas fa-eye input-icon toggle-password" id="togglePassword"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="captcha">Captcha</label>
                        <div class="captcha-wrapper">
                            <div class="captcha-display">
                                <span id="captchaQuestion"><?php echo $num1; ?> + <?php echo $num2; ?> =</span>
                                <input type="hidden" name="captcha_value" value="<?php echo $captcha_sum; ?>">
                                <input type="number" id="captcha_answer" name="captcha_answer" placeholder="?" required>
                                <button type="button" class="captcha-refresh" id="refreshCaptcha" title="Refresh Captcha">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            <div id="captchaFeedback" class="captcha-feedback"></div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-signin">
                        Sign In
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
                
                <a href="forgot_password.php" class="forgot-password">Forgot Password</a>
            </div>
        </div>
    </div>
    
    <script src="assets/js/login.js"></script>
</body>
</html>

