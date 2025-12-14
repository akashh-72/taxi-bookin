<div class="container">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-plus"></i> Create Ride</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= url('/rides') ?>">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="customer_id" class="form-label">Customer *</label>
                            <select class="form-select" id="customer_id" name="customer_id" required>
                                <option value="">Select Customer</option>
                                <option value="1">John Doe</option>
                                <option value="2">Alice Johnson</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="driver_id" class="form-label">Driver *</label>
                            <select class="form-select" id="driver_id" name="driver_id" required>
                                <option value="">Select Driver</option>
                                <option value="2">Jane Smith</option>
                                <option value="3">Bob Wilson</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="pickup_address" class="form-label">Pickup Address *</label>
                    <textarea class="form-control" id="pickup_address" name="pickup_address" rows="2" required><?= e(old('pickup_address')) ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="destination_address" class="form-label">Destination Address *</label>
                    <textarea class="form-control" id="destination_address" name="destination_address" rows="2" required><?= e(old('destination_address')) ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="scheduled_at" class="form-label">Scheduled Date & Time *</label>
                            <input type="datetime-local" class="form-control" id="scheduled_at" name="scheduled_at" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="vehicle_id" class="form-label">Vehicle</label>
                            <select class="form-select" id="vehicle_id" name="vehicle_id">
                                <option value="">Select Vehicle</option>
                                <option value="1">Toyota Camry (ABC-123)</option>
                                <option value="2">Honda Civic (XYZ-789)</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Create Ride
                    </button>
                    <a href="<?= url('/rides') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>