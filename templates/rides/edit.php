<div class="container">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-edit"></i> Edit Ride</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= url('/rides/' . $ride_id) ?>">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="customer_id" class="form-label">Customer *</label>
                            <select class="form-select" id="customer_id" name="customer_id" required>
                                <option value="">Select Customer</option>
                                <option value="1">John Doe</option>
                                <option value="4">Alice Johnson</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="driver_id" class="form-label">Driver *</label>
                            <select class="form-select" id="driver_id" name="driver_id" required>
                                <option value="">Select Driver</option>
                                <option value="2">Jane Smith</option>
                                <option value="5">Bob Wilson</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="pickup_address" class="form-label">Pickup Address *</label>
                    <textarea class="form-control" id="pickup_address" name="pickup_address" rows="2" required>123 Main St, Springfield, IL 62701</textarea>
                </div>
                
                <div class="form-group">
                    <label for="destination_address" class="form-label">Destination Address *</label>
                    <textarea class="form-control" id="destination_address" name="destination_address" rows="2" required>456 Oak Ave, Springfield, IL 62702</textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="scheduled_at" class="form-label">Scheduled Date & Time *</label>
                            <input type="datetime-local" class="form-control" id="scheduled_at" name="scheduled_at" value="2024-01-15T10:30" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="in_progress" selected>In Progress</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="no_show">No Show</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Update Ride
                    </button>
                    <a href="<?= url('/rides') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>