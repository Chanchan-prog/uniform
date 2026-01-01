<?php
/**
 * Admin - User Management
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/rbac.php';

adminOnly();

$pdo = getDBConnection();
$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'add' || $action === 'edit') {
            $name = sanitizeInput($_POST['name'] ?? '');
            $username = sanitizeInput($_POST['username'] ?? '');
            $role = sanitizeInput($_POST['role'] ?? 'student');
            $status = sanitizeInput($_POST['status'] ?? 'active');
            
            if (empty($name) || empty($username)) {
                $error = 'Name and username are required.';
            } else {
                try {
                    if ($action === 'add') {
                        $password = $_POST['password'] ?? '';
                        if (empty($password)) {
                            $error = 'Password is required for new users.';
                        } else {
                            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                            $stmt = $pdo->prepare("INSERT INTO users (name, username, password, role, status) VALUES (?, ?, ?, ?, ?)");
                            $stmt->execute([$name, $username, $hashedPassword, $role, $status]);
                            $success = 'User added successfully!';
                        }
                    } else {
                        $id = (int)($_POST['id'] ?? 0);
                        $stmt = $pdo->prepare("UPDATE users SET name = ?, username = ?, role = ?, status = ? WHERE id = ?");
                        $stmt->execute([$name, $username, $role, $status, $id]);
                        
                        // Update password if provided
                        if (!empty($_POST['password'])) {
                            $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
                            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                            $stmt->execute([$hashedPassword, $id]);
                        }
                        
                        $success = 'User updated successfully!';
                    }
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $error = 'Username already exists.';
                    } else {
                        $error = 'Database error occurred.';
                    }
                }
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id == getCurrentUserId()) {
                $error = 'You cannot delete your own account.';
            } else {
                try {
                    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                    $stmt->execute([$id]);
                    $success = 'User deleted successfully!';
                } catch (PDOException $e) {
                    $error = 'Failed to delete user.';
                }
            }
        }
    }
}

// Get all users
try {
    $stmt = $pdo->query("SELECT id, name, username, role, status, created_at FROM users ORDER BY role, name");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $users = [];
    $error = 'Failed to load users.';
}

$pageTitle = 'Manage Users';
$currentPage = 'users';
include __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <div style="padding: 20px 30px;">
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
            <div>
                <h1 class="page-title">Manage Users</h1>
                <p class="page-subtitle">Add, edit, and manage system users</p>
            </div>
            <button class="btn btn-primary" data-modal-open="addUserModal" style="margin-top: 0; white-space: nowrap;">
                <i class="fas fa-plus"></i> Add New User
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
                <h2 class="card-title">Users List</h2>
            </div>
        
        <?php if (empty($users)): ?>
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <p>No users found.</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td>
                                    <span class="badge badge-info">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?php echo $user['status'] === 'active' ? 'badge-success' : 'badge-danger'; ?>">
                                        <?php echo ucfirst($user['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <button class="btn btn-primary" onclick="editUser(<?php echo htmlspecialchars(json_encode($user)); ?>)" style="padding: 6px 12px; font-size: 13px;">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <?php if ($user['id'] != getCurrentUserId()): ?>
                                            <form method="POST" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" class="btn btn-danger" data-confirm-delete style="padding: 6px 12px; font-size: 13px;">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add/Edit User Modal -->
<div class="modal" id="addUserModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title" id="modalTitle">Add New User</h2>
            <button class="close-modal">&times;</button>
        </div>
        <form method="POST" action="" id="userForm">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="userId">
            
            <div class="form-group-full">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group-full">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group-full">
                <label for="password" id="passwordLabel">Password *</label>
                <input type="password" id="password" name="password">
                <small style="color: #666; font-size: 12px;" id="passwordHint">Leave blank to keep current password when editing</small>
            </div>
            
            <div class="form-row">
                <div class="form-group-full">
                    <label for="role">Role *</label>
                    <select id="role" name="role" required>
                        <option value="student">Student</option>
                        <option value="staff">Staff</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group-full">
                    <label for="status">Status *</label>
                    <select id="status" name="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary close-modal">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function editUser(user) {
    document.getElementById('modalTitle').textContent = 'Edit User';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('userId').value = user.id;
    document.getElementById('name').value = user.name;
    document.getElementById('username').value = user.username;
    document.getElementById('role').value = user.role;
    document.getElementById('status').value = user.status;
    document.getElementById('password').required = false;
    document.getElementById('passwordLabel').textContent = 'Password (leave blank to keep current)';
    document.getElementById('addUserModal').classList.add('show');
}

// Reset form when opening add modal
document.querySelector('[data-modal-open="addUserModal"]').addEventListener('click', function() {
    document.getElementById('modalTitle').textContent = 'Add New User';
    document.getElementById('formAction').value = 'add';
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('password').required = true;
    document.getElementById('passwordLabel').textContent = 'Password *';
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

