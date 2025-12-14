<div class="container">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-car"></i> Vehicle Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> <?= e($vehicle['id']) ?></p>
                    <p><strong>Make/Model:</strong> <?= e($vehicle['make'] . ' ' . $vehicle['model']) ?></p>
                    <p><strong>Year:</strong> <?= e($vehicle['year']) ?></p>
                    <p><strong>License Plate:</strong> <?= e($vehicle['license_plate']) ?></p>
                    <p><strong>Capacity:</strong> <?= e($vehicle['capacity']) ?> passengers</p>
                    <p><strong>Color:</strong> <?= e($vehicle['color'] ?? 'N/A') ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Owner:</strong> <?= e($vehicle['owner_name']) ?></p>
                    <p><strong>Owner Email:</strong> <?= e($vehicle['owner_email']) ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?= $vehicle['status'] === 'active' ? 'success' : 'secondary' ?>">
                            <?= e(ucfirst($vehicle['status'])) ?>
                        </span>
                    </p>
                    <p><strong>Created:</strong> <?= e($vehicle['created_at']) ?></p>
                    <p><strong>VIN:</strong> <?= e($vehicle['vin'] ?? 'N/A') ?></p>
                    <p><strong>Insurance:</strong> <?= e($vehicle['insurance_info'] ?? 'N/A') ?></p>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="<?= url('/vehicles') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Vehicles
            </a>
            <a href="<?= url('/vehicles/' . $vehicle['id'] . '/edit') ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Vehicle
            </a>
        </div>
    </div>
</div>