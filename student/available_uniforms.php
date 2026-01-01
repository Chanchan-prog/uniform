<?php
/**
 * Student - Available Uniforms
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniforms.php';

studentOnly();

// Get available uniforms
$filters = [
    'status' => 'available',
    'search' => sanitizeInput($_GET['search'] ?? ''),
    'category' => sanitizeInput($_GET['category'] ?? ''),
    'size' => sanitizeInput($_GET['size'] ?? '')
];

$uniforms = getAllUniforms($filters);
$categories = getAvailableCategories();
$sizes = getAvailableSizes();

$pageTitle = 'Available Uniforms';
$currentPage = 'available';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">Available Uniforms</h1>
            <p class="page-subtitle">Browse and view all available uniform items</p>
        </div>
        
        <!-- Filters -->
        <form method="GET" action="" style="margin-bottom: 20px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div class="form-group-full">
                <input type="text" name="search" placeholder="Search by name or category..." value="<?php echo htmlspecialchars($filters['search']); ?>">
            </div>
            <div class="form-group-full">
                <select name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $filters['category'] === $cat ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group-full">
                <select name="size">
                    <option value="">All Sizes</option>
                    <?php foreach ($sizes as $size): ?>
                        <option value="<?php echo htmlspecialchars($size); ?>" <?php echo $filters['size'] === $size ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($size); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group-full">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="available_uniforms.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>
    
    <div style="padding: 0 30px 30px 30px;">
        <?php if (empty($uniforms)): ?>
            <div class="content-card">
                <div class="empty-state">
                    <i class="fas fa-tshirt"></i>
                    <p>No uniforms available at the moment.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="uniforms-grid">
                <?php foreach ($uniforms as $uniform): ?>
                    <div class="uniform-card">
                        <div class="uniform-image">
                            <?php if ($uniform['image']): ?>
                                <img src="<?php echo getBaseUrl() . 'uploads/uniforms/' . htmlspecialchars($uniform['image']); ?>" alt="<?php echo htmlspecialchars($uniform['name']); ?>" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <?php endif; ?>
                            <div class="placeholder" style="display: <?php echo ($uniform['image'] ?? '') ? 'none' : 'flex'; ?>;">
                                <i class="fas fa-tshirt"></i>
                                <span>No Image</span>
                            </div>
                        </div>
                        <div class="uniform-info">
                            <h3 class="uniform-name"><?php echo htmlspecialchars($uniform['name']); ?></h3>
                            <div class="uniform-details">
                                <span class="uniform-category"><?php echo htmlspecialchars($uniform['category']); ?></span>
                                <span class="uniform-size">Size: <?php echo htmlspecialchars($uniform['size']); ?></span>
                            </div>
                            <div class="uniform-stock">
                                <span class="stock-label">Available:</span>
                                <span class="stock-quantity <?php echo $uniform['quantity'] > 10 ? 'in-stock' : ($uniform['quantity'] > 0 ? 'low-stock' : 'out-stock'); ?>">
                                    <?php echo number_format($uniform['quantity']); ?>
                                </span>
                            </div>
                            <div class="uniform-price">
                                <span class="price-label">Price:</span>
                                <span class="price-value">₱<?php echo number_format($uniform['price'], 2); ?></span>
                            </div>
                            <?php if ($uniform['description']): ?>
                                <p class="uniform-description"><?php echo htmlspecialchars($uniform['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

