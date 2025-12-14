<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-car"></i> Vehicles</h1>
        <a href="<?= url('/vehicles/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create Vehicle
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">All Vehicles</h5>
                <input type="text" class="form-control" placeholder="Search vehicles..." style="max-width: 300px;" data-search="#vehicles-table">
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="vehicles-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Make/Model</th>
                            <th>Year</th>
                            <th>License Plate</th>
                            <th>Capacity</th>
                            <th>Owner</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vehicles as $vehicle): ?>
                        <tr>
                            <td><?= e($vehicle['id']) ?></td>
                            <td><?= e($vehicle['make'] . ' ' . $vehicle['model']) ?></td>
                            <td><?= e($vehicle['year']) ?></td>
                            <td><?= e($vehicle['license_plate']) ?></td>
                            <td><?= e($vehicle['capacity']) ?></td>
                            <td><?= e($vehicle['owner_name']) ?></td>
                            <td>
                                <span class="badge bg-<?= $vehicle['status'] === 'active' ? 'success' : 'secondary' ?>">
                                    <?= e(ucfirst($vehicle['status'])) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= url('/vehicles/' . $vehicle['id']) ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="<?= url('/vehicles/' . $vehicle['id'] . '/edit') ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form method="POST" action="<?= url('/vehicles/' . $vehicle['id'] . '/delete') ?>" style="display: inline;">
                                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" data-confirm="Are you sure you want to delete this vehicle?">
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