<?php
/**
 * Admin - Uniforms Management
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/uniforms.php';

adminOnly();

$pdo = getDBConnection();
$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'add' || $action === 'edit') {
            $data = [
                'name' => sanitizeInput($_POST['name'] ?? ''),
                'category' => sanitizeInput($_POST['category'] ?? ''),
                'size' => sanitizeInput($_POST['size'] ?? ''),
                'quantity' => (int)($_POST['quantity'] ?? 0),
                'price' => (float)($_POST['price'] ?? 0),
                'status' => sanitizeInput($_POST['status'] ?? 'available'),
                'description' => sanitizeInput($_POST['description'] ?? '')
            ];
            
            if ($action === 'add') {
                if (addUniform($data)) {
                    $success = 'Uniform added successfully!';
                } else {
                    $error = 'Failed to add uniform.';
                }
            } else {
                $id = (int)($_POST['id'] ?? 0);
                if (updateUniform($id, $data)) {
                    $success = 'Uniform updated successfully!';
                } else {
                    $error = 'Failed to update uniform.';
                }
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if (deleteUniform($id)) {
                $success = 'Uniform deleted successfully!';
            } else {
                $error = 'Failed to delete uniform.';
            }
        }
    }
}

// Get filters
$filters = [
    'search' => sanitizeInput($_GET['search'] ?? ''),
    'category' => sanitizeInput($_GET['category'] ?? ''),
    'size' => sanitizeInput($_GET['size'] ?? ''),
    'status' => sanitizeInput($_GET['status'] ?? '')
];

// Get uniforms
$uniforms = getAllUniforms($filters);
$categories = getAvailableCategories();
$sizes = getAvailableSizes();

$pageTitle = 'Manage Uniforms';
$currentPage = 'uniforms';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
            <div>
                <h1 class="page-title">Manage Uniforms</h1>
                <p class="page-subtitle">Add, edit, and manage uniform inventory</p>
            </div>
            <button class="btn btn-primary" data-modal-open="addUniformModal" style="margin-top: 0; white-space: nowrap;">
                <i class="fas fa-plus"></i> Add New Uniform
            </button>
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
            <h2 class="card-title">Uniforms List</h2>
            <button class="btn btn-primary" data-modal-open="addUniformModal">
                <i class="fas fa-plus"></i> Add New Uniform
            </button>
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
                <select name="status">
                    <option value="">All Status</option>
                    <option value="available" <?php echo $filters['status'] === 'available' ? 'selected' : ''; ?>>Available</option>
                    <option value="out_of_stock" <?php echo $filters['status'] === 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                    <option value="discontinued" <?php echo $filters['status'] === 'discontinued' ? 'selected' : ''; ?>>Discontinued</option>
                </select>
            </div>
            <div class="form-group-full">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="uniforms.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>
        
        <?php if (empty($uniforms)): ?>
            <div class="empty-state">
                <i class="fas fa-tshirt"></i>
                <p>No uniforms found.</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Size</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($uniforms as $uniform): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($uniform['name']); ?></td>
                                <td><?php echo htmlspecialchars($uniform['category']); ?></td>
                                <td><?php echo htmlspecialchars($uniform['size']); ?></td>
                                <td><?php echo number_format($uniform['quantity']); ?></td>
                                <td>₱<?php echo number_format($uniform['price'], 2); ?></td>
                                <td>
                                    <span class="badge <?php 
                                        echo $uniform['status'] === 'available' ? 'badge-success' : 
                                            ($uniform['status'] === 'out_of_stock' ? 'badge-danger' : 'badge-warning'); 
                                    ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $uniform['status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-primary" onclick="editUniform(<?php echo htmlspecialchars(json_encode($uniform)); ?>)">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this uniform?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $uniform['id']; ?>">
                                        <button type="submit" class="btn btn-danger" data-confirm-delete>
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add/Edit Uniform Modal -->
<div class="modal" id="addUniformModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title" id="modalTitle">Add New Uniform</h2>
            <button class="close-modal">&times;</button>
        </div>
        <form method="POST" action="" id="uniformForm">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="uniformId">
            
            <div class="form-row">
                <div class="form-group-full">
                    <label for="name">Uniform Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group-full">
                    <label for="category">Category *</label>
                    <input type="text" id="category" name="category" list="categories" required>
                    <datalist id="categories">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group-full">
                    <label for="size">Size *</label>
                    <select id="size" name="size" required>
                        <option value="">Select Size</option>
                        <?php foreach ($sizes as $size): ?>
                            <option value="<?php echo htmlspecialchars($size); ?>"><?php echo htmlspecialchars($size); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group-full">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" min="0" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group-full">
                    <label for="price">Price (₱) *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required>
                </div>
                <div class="form-group-full">
                    <label for="status">Status *</label>
                    <select id="status" name="status" required>
                        <option value="available">Available</option>
                        <option value="out_of_stock">Out of Stock</option>
                        <option value="discontinued">Discontinued</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group-full">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3"></textarea>
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary close-modal">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function editUniform(uniform) {
    document.getElementById('modalTitle').textContent = 'Edit Uniform';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('uniformId').value = uniform.id;
    document.getElementById('name').value = uniform.name;
    document.getElementById('category').value = uniform.category;
    document.getElementById('size').value = uniform.size;
    document.getElementById('quantity').value = uniform.quantity;
    document.getElementById('price').value = uniform.price;
    document.getElementById('status').value = uniform.status;
    document.getElementById('description').value = uniform.description || '';
    document.getElementById('addUniformModal').classList.add('show');
}

// Reset form when opening add modal
document.querySelector('[data-modal-open="addUniformModal"]').addEventListener('click', function() {
    document.getElementById('modalTitle').textContent = 'Add New Uniform';
    document.getElementById('formAction').value = 'add';
    document.getElementById('uniformForm').reset();
    document.getElementById('uniformId').value = '';
});
</script>

        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

