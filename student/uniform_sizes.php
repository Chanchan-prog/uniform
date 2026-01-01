<?php
/**
 * Student - Uniform Sizes
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniforms.php';

studentOnly();

$pdo = getDBConnection();

// Get all unique sizes with their uniform images
$sizes = getAvailableSizes();
$sizeData = [];

try {
    foreach ($sizes as $size) {
        // Get a sample uniform for each size (preferably with image)
        $stmt = $pdo->prepare("
            SELECT DISTINCT name, category, image 
            FROM uniforms 
            WHERE size = ? AND status = 'available'
            ORDER BY image IS NOT NULL DESC, name ASC
            LIMIT 1
        ");
        $stmt->execute([$size]);
        $sample = $stmt->fetch();
        
        // Get all uniforms for this size
        $stmt = $pdo->prepare("
            SELECT name, category, quantity, price, image
            FROM uniforms 
            WHERE size = ? AND status = 'available'
            ORDER BY name, category
        ");
        $stmt->execute([$size]);
        $uniforms = $stmt->fetchAll();
        
        $sizeData[$size] = [
            'sample' => $sample,
            'uniforms' => $uniforms,
            'total_available' => array_sum(array_column($uniforms, 'quantity'))
        ];
    }
} catch (PDOException $e) {
    error_log("Get size data error: " . $e->getMessage());
}

$pageTitle = 'Uniform Sizes';
$currentPage = 'sizes';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header">
            <h1 class="page-title">Uniform Sizes</h1>
            <p class="page-subtitle">View uniform designs and available sizes</p>
        </div>
    </div>
    
    <div style="padding: 0 30px 30px 30px;">
        <div class="sizes-container">
            <?php foreach ($sizeData as $size => $data): ?>
                <div class="size-section">
                    <div class="size-header">
                        <h2 class="size-title"><?php echo htmlspecialchars($size); ?></h2>
                        <span class="size-count"><?php echo count($data['uniforms']); ?> items available</span>
                    </div>
                    
                    <div class="size-content">
                        <div class="size-image-preview">
                            <?php if ($data['sample'] && $data['sample']['image']): ?>
                                <img src="<?php echo getBaseUrl() . 'uploads/uniforms/' . htmlspecialchars($data['sample']['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($data['sample']['name']); ?> - <?php echo htmlspecialchars($size); ?>"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="image-placeholder" style="display: none;">
                                    <i class="fas fa-tshirt"></i>
                                    <span>No Image Available</span>
                                </div>
                                <div class="image-label">
                                    <strong><?php echo htmlspecialchars($data['sample']['name']); ?></strong>
                                    <span><?php echo htmlspecialchars($data['sample']['category']); ?></span>
                                </div>
                            <?php else: ?>
                                <div class="image-placeholder">
                                    <i class="fas fa-tshirt"></i>
                                    <span>No Image Available</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="size-uniforms-list">
                            <h3>Available Items in <?php echo htmlspecialchars($size); ?>:</h3>
                            <?php if (empty($data['uniforms'])): ?>
                                <p style="color: #999; padding: 20px;">No uniforms available in this size.</p>
                            <?php else: ?>
                                <div class="uniforms-list-table">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Category</th>
                                                <th>Available</th>
                                                <th>Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($data['uniforms'] as $uniform): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($uniform['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($uniform['category']); ?></td>
                                                    <td>
                                                        <span class="badge <?php echo $uniform['quantity'] > 10 ? 'badge-success' : ($uniform['quantity'] > 0 ? 'badge-warning' : 'badge-danger'); ?>">
                                                            <?php echo number_format($uniform['quantity']); ?>
                                                        </span>
                                                    </td>
                                                    <td>₱<?php echo number_format($uniform['price'], 2); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

