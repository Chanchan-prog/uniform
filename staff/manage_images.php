<?php
/**
 * Staff - Manage Uniform Images
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniforms.php';

staffAndAdmin();

$pdo = getDBConnection();
$error = '';
$success = '';

// Create uploads directory if it doesn't exist
$uploadDir = __DIR__ . '/../uploads/uniforms/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['uniform_image'])) {
    $uniformId = (int)($_POST['uniform_id'] ?? 0);
    
    if ($uniformId <= 0) {
        $error = 'Please select a uniform.';
    } elseif (!isset($_FILES['uniform_image']) || $_FILES['uniform_image']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please select an image file to upload.';
    } else {
        $file = $_FILES['uniform_image'];
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            $error = 'Invalid file type. Only JPEG, PNG, GIF, and WebP images are allowed.';
        } elseif ($file['size'] > $maxSize) {
            $error = 'File size too large. Maximum size is 5MB.';
        } else {
            // Get uniform info
            $uniform = getUniformById($uniformId);
            if (!$uniform) {
                $error = 'Uniform not found.';
            } else {
                // Generate unique filename
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'uniform_' . $uniformId . '_' . time() . '.' . $extension;
                $filepath = $uploadDir . $filename;
                
                // Delete old image if exists
                if ($uniform['image'] && file_exists($uploadDir . $uniform['image'])) {
                    unlink($uploadDir . $uniform['image']);
                }
                
                // Upload new image
                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    // Update database
                    try {
                        $stmt = $pdo->prepare("UPDATE uniforms SET image = ? WHERE id = ?");
                        $stmt->execute([$filename, $uniformId]);
                        $success = 'Image uploaded successfully!';
                    } catch (PDOException $e) {
                        unlink($filepath); // Delete uploaded file if DB update fails
                        $error = 'Failed to update database.';
                    }
                } else {
                    $error = 'Failed to upload image.';
                }
            }
        }
    }
}

// Handle image deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_image'])) {
    $uniformId = (int)($_POST['uniform_id'] ?? 0);
    $uniform = getUniformById($uniformId);
    
    if ($uniform && $uniform['image']) {
        $imagePath = $uploadDir . $uniform['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        try {
            $stmt = $pdo->prepare("UPDATE uniforms SET image = NULL WHERE id = ?");
            $stmt->execute([$uniformId]);
            $success = 'Image deleted successfully!';
        } catch (PDOException $e) {
            $error = 'Failed to delete image from database.';
        }
    }
}

// Get all uniforms grouped by name and category
try {
    $stmt = $pdo->query("
        SELECT DISTINCT name, category 
        FROM uniforms 
        ORDER BY name, category
    ");
    $uniformGroups = $stmt->fetchAll();
} catch (PDOException $e) {
    $uniformGroups = [];
}

// Get uniforms for selected group
$selectedGroup = sanitizeInput($_GET['group'] ?? '');
$uniforms = [];
if ($selectedGroup) {
    list($name, $category) = explode('|', $selectedGroup);
    try {
        $stmt = $pdo->prepare("
            SELECT id, name, category, size, image 
            FROM uniforms 
            WHERE name = ? AND category = ?
            ORDER BY size
        ");
        $stmt->execute([$name, $category]);
        $uniforms = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error = 'Failed to load uniforms.';
    }
}

$pageTitle = 'Manage Uniform Images';
$currentPage = 'images';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">Manage Uniform Images</h1>
            <p class="page-subtitle">Upload and manage uniform images for student viewing</p>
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
            <div class="card-header">
                <h2 class="card-title">Select Uniform Group</h2>
            </div>
            
            <form method="GET" action="" style="margin-bottom: 30px;">
                <div class="form-group-full">
                    <label for="group">Uniform Name & Category</label>
                    <select id="group" name="group" onchange="this.form.submit()" style="width: 100%; padding: 12px;">
                        <option value="">-- Select Uniform Group --</option>
                        <?php foreach ($uniformGroups as $group): ?>
                            <option value="<?php echo htmlspecialchars($group['name'] . '|' . $group['category']); ?>" 
                                    <?php echo $selectedGroup === ($group['name'] . '|' . $group['category']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($group['name'] . ' - ' . $group['category']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
            
            <?php if (!empty($uniforms)): ?>
                <div class="uniform-images-grid">
                    <?php foreach ($uniforms as $uniform): ?>
                        <div class="uniform-image-item">
                            <div class="image-preview">
                                <?php if ($uniform['image']): ?>
                                    <img src="<?php echo getBaseUrl() . 'uploads/uniforms/' . htmlspecialchars($uniform['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($uniform['name']); ?>">
                                <?php else: ?>
                                    <div class="no-image">
                                        <i class="fas fa-image"></i>
                                        <span>No Image</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="image-info">
                                <h4><?php echo htmlspecialchars($uniform['name']); ?></h4>
                                <p><?php echo htmlspecialchars($uniform['category']); ?> - <?php echo htmlspecialchars($uniform['size']); ?></p>
                            </div>
                            <form method="POST" action="" enctype="multipart/form-data" class="image-upload-form">
                                <input type="hidden" name="uniform_id" value="<?php echo $uniform['id']; ?>">
                                <div class="form-group-full">
                                    <label for="image_<?php echo $uniform['id']; ?>">Upload Image</label>
                                    <input type="file" id="image_<?php echo $uniform['id']; ?>" name="uniform_image" accept="image/*" required>
                                    <small style="color: #666;">Max size: 5MB (JPEG, PNG, GIF, WebP)</small>
                                </div>
                                <div style="display: flex; gap: 10px; margin-top: 10px;">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-upload"></i> Upload
                                    </button>
                                    <?php if ($uniform['image']): ?>
                                        <button type="submit" name="delete_image" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this image?');">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php elseif ($selectedGroup): ?>
                <div class="empty-state">
                    <i class="fas fa-tshirt"></i>
                    <p>No uniforms found for this group.</p>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-hand-pointer"></i>
                    <p>Please select a uniform group to manage images.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

