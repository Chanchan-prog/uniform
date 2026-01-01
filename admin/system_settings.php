<?php
/**
 * Admin - System Settings
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/system_settings.php';

adminOnly();

$pdo = getDBConnection();
$error = '';
$success = '';

// Create uploads directory if it doesn't exist
$logoDir = __DIR__ . '/../uploads/logos/';
$faviconDir = __DIR__ . '/../uploads/favicons/';
if (!file_exists($logoDir)) {
    mkdir($logoDir, 0777, true);
}
if (!file_exists($faviconDir)) {
    mkdir($faviconDir, 0777, true);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = getCurrentUserId();
    
    // Handle logo upload
    if (isset($_FILES['school_logo']) && $_FILES['school_logo']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['school_logo'];
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            $error = 'Invalid logo file type. Only JPEG, PNG, GIF, WebP, and SVG images are allowed.';
        } elseif ($file['size'] > $maxSize) {
            $error = 'Logo file size too large. Maximum size is 2MB.';
        } else {
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'school_logo_' . time() . '.' . $extension;
            $filepath = $logoDir . $filename;
            
            // Delete old logo if exists
            $oldLogo = getSystemSetting('school_logo');
            if ($oldLogo && file_exists(__DIR__ . '/../uploads/logos/' . $oldLogo)) {
                unlink(__DIR__ . '/../uploads/logos/' . $oldLogo);
            }
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                setSystemSetting('school_logo', $filename, $userId);
            } else {
                $error = 'Failed to upload logo.';
            }
        }
    }
    
    // Handle favicon upload
    if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['favicon'];
        $allowedTypes = ['image/x-icon', 'image/vnd.microsoft.icon', 'image/png', 'image/svg+xml'];
        $maxSize = 512 * 1024; // 512KB
        
        if (!in_array($file['type'], $allowedTypes)) {
            $error = 'Invalid favicon file type. Only ICO, PNG, and SVG files are allowed.';
        } elseif ($file['size'] > $maxSize) {
            $error = 'Favicon file size too large. Maximum size is 512KB.';
        } else {
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'favicon_' . time() . '.' . $extension;
            $filepath = $faviconDir . $filename;
            
            // Delete old favicon if exists
            $oldFavicon = getSystemSetting('favicon');
            if ($oldFavicon && file_exists(__DIR__ . '/../uploads/favicons/' . $oldFavicon)) {
                unlink(__DIR__ . '/../uploads/favicons/' . $oldFavicon);
            }
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                setSystemSetting('favicon', $filename, $userId);
            } else {
                $error = 'Failed to upload favicon.';
            }
        }
    }
    
    // Update text settings
    if (empty($error)) {
        $settings = [
            'school_name' => sanitizeInput($_POST['school_name'] ?? ''),
            'school_motto' => sanitizeInput($_POST['school_motto'] ?? ''),
            'school_founded' => sanitizeInput($_POST['school_founded'] ?? ''),
            'school_address' => sanitizeInput($_POST['school_address'] ?? ''),
            'organization_name' => sanitizeInput($_POST['organization_name'] ?? ''),
            'organization_tagline' => sanitizeInput($_POST['organization_tagline'] ?? '')
        ];
        
        foreach ($settings as $key => $value) {
            setSystemSetting($key, $value, $userId);
        }
        
        if (empty($error)) {
            $success = 'System settings updated successfully!';
        }
    }
}

// Get current settings
$currentSettings = getAllSystemSettings();

$pageTitle = 'System Settings';
$currentPage = 'settings';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">System Settings</h1>
            <p class="page-subtitle">Manage school information and branding</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
    </div>
    
    <div style="padding: 0 30px 30px 30px;">
        <form method="POST" action="" enctype="multipart/form-data">
            <!-- School Information Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">School Information</h2>
                </div>
                
                <div class="form-group-full">
                    <label for="school_name">School Name *</label>
                    <input type="text" id="school_name" name="school_name" 
                           value="<?php echo htmlspecialchars($currentSettings['school_name'] ?? 'Cagayan De Oro College'); ?>" 
                           required>
                </div>
                
                <div class="form-group-full">
                    <label for="school_motto">School Motto</label>
                    <input type="text" id="school_motto" name="school_motto" 
                           value="<?php echo htmlspecialchars($currentSettings['school_motto'] ?? 'PRO DEO ET HUMANITATE'); ?>">
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="school_founded">Founded Year</label>
                        <input type="text" id="school_founded" name="school_founded" 
                               value="<?php echo htmlspecialchars($currentSettings['school_founded'] ?? '1948'); ?>">
                    </div>
                    <div class="form-group-full">
                        <label for="school_address">School Address</label>
                        <input type="text" id="school_address" name="school_address" 
                               value="<?php echo htmlspecialchars($currentSettings['school_address'] ?? 'Max Suniel St. Carmen, Cagayan de Oro City, Misamis Oriental, Philippines 9000'); ?>">
                    </div>
                </div>
            </div>
            
            <!-- Organization Information Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Organization Information</h2>
                </div>
                
                <div class="form-group-full">
                    <label for="organization_name">Organization Name</label>
                    <input type="text" id="organization_name" name="organization_name" 
                           value="<?php echo htmlspecialchars($currentSettings['organization_name'] ?? 'PHINMA EDUCATION'); ?>">
                </div>
                
                <div class="form-group-full">
                    <label for="organization_tagline">Organization Tagline</label>
                    <input type="text" id="organization_tagline" name="organization_tagline" 
                           value="<?php echo htmlspecialchars($currentSettings['organization_tagline'] ?? 'MAKING LIVES BETTER THROUGH EDUCATION'); ?>">
                </div>
            </div>
            
            <!-- Logo Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">School Logo</h2>
                </div>
                
                <?php 
                $currentLogo = getSystemSetting('school_logo');
                if ($currentLogo && file_exists(__DIR__ . '/../uploads/logos/' . $currentLogo)): 
                ?>
                    <div style="margin-bottom: 20px;">
                        <label>Current Logo:</label>
                        <div style="margin-top: 10px;">
                            <img src="<?php echo getBaseUrl() . 'uploads/logos/' . htmlspecialchars($currentLogo); ?>" 
                                 alt="School Logo" 
                                 style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; padding: 10px; border-radius: 8px;">
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="form-group-full">
                    <label for="school_logo">Upload New Logo</label>
                    <input type="file" id="school_logo" name="school_logo" accept="image/*">
                    <small style="color: #666;">Max size: 2MB (JPEG, PNG, GIF, WebP, SVG)</small>
                </div>
            </div>
            
            <!-- Favicon Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Favicon</h2>
                </div>
                
                <?php 
                $currentFavicon = getSystemSetting('favicon');
                if ($currentFavicon && file_exists(__DIR__ . '/../uploads/favicons/' . $currentFavicon)): 
                ?>
                    <div style="margin-bottom: 20px;">
                        <label>Current Favicon:</label>
                        <div style="margin-top: 10px;">
                            <img src="<?php echo getBaseUrl() . 'uploads/favicons/' . htmlspecialchars($currentFavicon); ?>" 
                                 alt="Favicon" 
                                 style="width: 32px; height: 32px; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="form-group-full">
                    <label for="favicon">Upload New Favicon</label>
                    <input type="file" id="favicon" name="favicon" accept=".ico,.png,.svg">
                    <small style="color: #666;">Max size: 512KB (ICO, PNG, SVG)</small>
                </div>
            </div>
            
            <div class="content-card">
                <div style="display: flex; gap: 15px; justify-content: flex-end;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Settings
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

