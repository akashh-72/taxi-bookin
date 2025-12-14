<div class="container">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-route"></i> Ride Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> <?= e($ride['id']) ?></p>
                    <p><strong>Customer:</strong> <?= e($ride['customer_name']) ?></p>
                    <p><strong>Driver:</strong> <?= e($ride['driver_name']) ?></p>
                    <p><strong>Vehicle:</strong> <?= e($ride['vehicle']) ?></p>
                    <p><strong>Pickup Address:</strong> <?= e($ride['pickup_address']) ?></p>
                    <p><strong>Destination Address:</strong> <?= e($ride['destination_address']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?= $ride['status'] === 'completed' ? 'success' : ($ride['status'] === 'in_progress' ? 'info' : 'warning') ?>">
                            <?= e(ucfirst(str_replace('_', ' ', $ride['status']))) ?>
                        </span>
                    </p>
                    <p><strong>Scheduled:</strong> <?= e(date('M j, Y g:i A', strtotime($ride['scheduled_at']))) ?></p>
                    <p><strong>Completed:</strong> <?= e($ride['completed_at'] ? date('M j, Y g:i A', strtotime($ride['completed_at'])) : 'N/A') ?></p>
                    <p><strong>Total Fare:</strong> $<?= number_format($ride['total_fare'], 2) ?></p>
                    <p><strong>Distance:</strong> <?= e($ride['distance']) ?></p>
                    <p><strong>Duration:</strong> <?= e($ride['duration']) ?></p>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="<?= url('/rides') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Rides
            </a>
            <a href="<?= url('/rides/' . $ride['id'] . '/edit') ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Ride
            </a>
        </div>
    </div>
</div>