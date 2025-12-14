<div class="container">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-eye"></i> User Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> <?= e($user['id']) ?></p>
                    <p><strong>Name:</strong> <?= e($user['name']) ?></p>
                    <p><strong>Email:</strong> <?= e($user['email']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Role:</strong> 
                        <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'driver' ? 'info' : 'secondary') ?>">
                            <?= e(ucfirst($user['role'])) ?>
                        </span>
                    </p>
                    <p><strong>Created:</strong> <?= e($user['created_at']) ?></p>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="<?= url('/users') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Users
            </a>
            <a href="<?= url('/users/' . $user['id'] . '/edit') ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit User
            </a>
        </div>
    </div>
</div>