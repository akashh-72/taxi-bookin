<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-route"></i> Rides</h1>
        <a href="<?= url('/rides/create') ?>" class="btn btn-success">
            <i class="fas fa-plus"></i> Create Ride
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">All Rides</h5>
                <input type="text" class="form-control" placeholder="Search rides..." style="max-width: 300px;" data-search="#rides-table">
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="rides-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Driver</th>
                            <th>Pickup</th>
                            <th>Destination</th>
                            <th>Status</th>
                            <th>Fare</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rides as $ride): ?>
                        <tr>
                            <td><?= e($ride['id']) ?></td>
                            <td><?= e($ride['customer_name']) ?></td>
                            <td><?= e($ride['driver_name']) ?></td>
                            <td><?= e($ride['pickup_address']) ?></td>
                            <td><?= e($ride['destination_address']) ?></td>
                            <td>
                                <span class="badge bg-<?= $ride['status'] === 'completed' ? 'success' : ($ride['status'] === 'in_progress' ? 'info' : 'warning') ?>">
                                    <?= e(ucfirst(str_replace('_', ' ', $ride['status']))) ?>
                                </span>
                            </td>
                            <td>$<?= number_format($ride['fare'], 2) ?></td>
                            <td><?= e(date('M j, Y', strtotime($ride['scheduled_at']))) ?></td>
                            <td>
                                <a href="<?= url('/rides/' . $ride['id']) ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="<?= url('/rides/' . $ride['id'] . '/edit') ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form method="POST" action="<?= url('/rides/' . $ride['id'] . '/delete') ?>" style="display: inline;">
                                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" data-confirm="Are you sure you want to delete this ride?">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>