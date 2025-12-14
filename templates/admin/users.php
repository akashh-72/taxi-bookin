<?php include '../templates/layouts/dashboard.php'; ?>

<?php ob_start(); ?>

<div class="dashboard-header">
    <h1><i class="fas fa-users"></i> User Management</h1>
    <p>Manage users, roles, and permissions</p>
</div>

<!-- Search and Filters -->
<div class="search-filters">
    <form method="GET" class="search-form">
        <div class="form-group">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" 
                   placeholder="Name, email, or phone..." 
                   value="<?= e($search ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="form-label">Role</label>
            <select name="role" class="form-control">
                <option value="">All Roles</option>
                <option value="customer" <?= ($role ?? '') === 'customer' ? 'selected' : '' ?>>Customer</option>
                <option value="driver" <?= ($role ?? '') === 'driver' ? 'selected' : '' ?>>Driver</option>
                <option value="admin" <?= ($role ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label"> </label>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Search
            </button>
        </div>
        <div class="form-group">
            <label class="form-label"> </label>
            <a href="/admin/users" class="btn btn-secondary">
                <i class="fas fa-times"></i> Clear
            </a>
        </div>
    </form>
</div>

<!-- Users Table -->
<div class="content-section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 class="section-title">
            <i class="fas fa-list"></i> Users (<?= number_format($totalUsers) ?> total)
        </h2>
        <button type="button" class="btn btn-success" onclick="showAddUserModal()">
            <i class="fas fa-plus"></i> Add User
        </button>
    </div>
    
    <?php if (!empty($users)): ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Total Rides</th>
                    <th>Completed Rides</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= e($user['id']) ?></td>
                    <td><?= e($user['name']) ?></td>
                    <td><?= e($user['email']) ?></td>
                    <td><?= e($user['phone'] ?? 'N/A') ?></td>
                    <td>
                        <span class="status-badge 
                            <?= $user['role'] === 'admin' ? 'admin' : ($user['role'] === 'driver' ? 'in-progress' : 'pending') ?>">
                            <?= e(ucfirst($user['role'])) ?>
                        </span>
                    </td>
                    <td><?= number_format($user['total_rides'] ?? 0) ?></td>
                    <td><?= number_format($user['completed_rides'] ?? 0) ?></td>
                    <td><?= e(date('M j, Y', strtotime($user['created_at']))) ?></td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <button type="button" class="btn btn-sm btn-primary" 
                                    onclick="viewUser(<?= e($user['id']) ?>)"
                                    title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-warning" 
                                    onclick="editUser(<?= e($user['id']) ?>)"
                                    title="Edit User">
                                <i class="fas fa-edit"></i>
                            </button>
                            <?php if ($user['role'] !== 'admin' || ($user['role'] === 'admin' && $user['id'] != $_SESSION['user_id'])): ?>
                            <button type="button" class="btn btn-sm btn-danger" 
                                    onclick="deleteUser(<?= e($user['id']) ?>)"
                                    title="Delete User">
                                <i class="fas fa-trash"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php if ($currentPage > 1): ?>
            <a href="?page=<?= $currentPage - 1 ?>&search=<?= urlencode($search ?? '') ?>&role=<?= urlencode($role ?? '') ?>">
                <i class="fas fa-chevron-left"></i> Previous
            </a>
        <?php endif; ?>
        
        <?php
        $startPage = max(1, $currentPage - 2);
        $endPage = min($totalPages, $currentPage + 2);
        
        for ($i = $startPage; $i <= $endPage; $i++):
        ?>
            <?php if ($i === $currentPage): ?>
                <span class="current"><?= $i ?></span>
            <?php else: ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search ?? '') ?>&role=<?= urlencode($role ?? '') ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        
        <?php if ($currentPage < $totalPages): ?>
            <a href="?page=<?= $currentPage + 1 ?>&search=<?= urlencode($search ?? '') ?>&role=<?= urlencode($role ?? '') ?>">
                Next <i class="fas fa-chevron-right"></i>
            </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <div style="text-align: center; padding: 40px; color: #666;">
        <i class="fas fa-users" style="font-size: 48px; margin-bottom: 20px; color: #ccc;"></i>
        <h3>No users found</h3>
        <p>Try adjusting your search criteria or add a new user.</p>
    </div>
    <?php endif; ?>
</div>

<!-- Add User Modal -->
<div id="addUserModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; max-width: 500px; width: 90%; max-height: 90%; overflow-y: auto;">
        <h3><i class="fas fa-user-plus"></i> Add New User</h3>
        <form id="addUserForm">
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="tel" class="form-control" name="phone">
            </div>
            
            <div class="form-group">
                <label class="form-label">Role *</label>
                <select class="form-control" name="role" required>
                    <option value="customer">Customer</option>
                    <option value="driver">Driver</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password *</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            
            <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="hideAddUserModal()">Cancel</button>
                <button type="submit" class="btn btn-success">Add User</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; max-width: 500px; width: 90%; max-height: 90%; overflow-y: auto;">
        <h3><i class="fas fa-user-edit"></i> Edit User</h3>
        <form id="editUserForm">
            <input type="hidden" name="user_id" id="editUserId">
            
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" class="form-control" name="name" id="editUserName" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" class="form-control" name="email" id="editUserEmail" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="tel" class="form-control" name="phone" id="editUserPhone">
            </div>
            
            <div class="form-group">
                <label class="form-label">Role *</label>
                <select class="form-control" name="role" id="editUserRole" required>
                    <option value="customer">Customer</option>
                    <option value="driver">Driver</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            
            <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="hideEditUserModal()">Cancel</button>
                <button type="submit" class="btn btn-warning">Update User</button>
            </div>
        </form>
    </div>
</div>

<script>
// User Management JavaScript

// Show add user modal
function showAddUserModal() {
    document.getElementById('addUserModal').style.display = 'block';
}

// Hide add user modal
function hideAddUserModal() {
    document.getElementById('addUserModal').style.display = 'none';
    document.getElementById('addUserForm').reset();
}

// Show edit user modal
function editUser(userId) {
    // In a real application, you would fetch user data via AJAX
    App.ajax(`/admin/user/${userId}`)
        .then(data => {
            document.getElementById('editUserId').value = data.user.id;
            document.getElementById('editUserName').value = data.user.name;
            document.getElementById('editUserEmail').value = data.user.email;
            document.getElementById('editUserPhone').value = data.user.phone || '';
            document.getElementById('editUserRole').value = data.user.role;
            document.getElementById('editUserModal').style.display = 'block';
        })
        .catch(error => {
            App.showAlert('Failed to load user data: ' + error.message, 'danger');
        });
}

// Hide edit user modal
function hideEditUserModal() {
    document.getElementById('editUserModal').style.display = 'none';
    document.getElementById('editUserForm').reset();
}

// View user details
function viewUser(userId) {
    window.open(`/admin/user/${userId}`, '_blank');
}

// Delete user
function deleteUser(userId) {
    if (!App.confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        return;
    }
    
    App.ajax(`/admin/user/${userId}/delete`, {
        method: 'POST'
    })
    .then(response => {
        App.showAlert('User deleted successfully', 'success');
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        App.showAlert('Failed to delete user: ' + error.message, 'danger');
    });
}

// Add user form submission
document.getElementById('addUserForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    const modal = document.getElementById('addUserModal');
    modal.classList.add('loading');
    
    App.ajax('/admin/users', {
        method: 'POST',
        body: JSON.stringify(data)
    })
    .then(response => {
        App.showAlert('User added successfully!', 'success');
        hideAddUserModal();
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        App.showAlert('Failed to add user: ' + error.message, 'danger');
        modal.classList.remove('loading');
    });
});

// Edit user form submission
document.getElementById('editUserForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const userId = document.getElementById('editUserId').value;
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    const modal = document.getElementById('editUserModal');
    modal.classList.add('loading');
    
    App.ajax(`/admin/user/${userId}/update`, {
        method: 'POST',
        body: JSON.stringify(data)
    })
    .then(response => {
        App.showAlert('User updated successfully!', 'success');
        hideEditUserModal();
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        App.showAlert('Failed to update user: ' + error.message, 'danger');
        modal.classList.remove('loading');
    });
});
</script>

<?php $content = ob_get_clean(); ?>