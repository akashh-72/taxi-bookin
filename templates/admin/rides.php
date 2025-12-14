<?php include '../templates/layouts/dashboard.php'; ?>

<?php ob_start(); ?>

<div class="dashboard-header">
    <h1><i class="fas fa-car"></i> Ride Management</h1>
    <p>Monitor and manage all rides in the system</p>
</div>

<!-- Search and Filters -->
<div class="search-filters">
    <form method="GET" class="search-form">
        <div class="form-group">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" 
                   placeholder="Customer, driver, address..." 
                   value="<?= e($search ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                <?php foreach ($rideStatuses as $status): ?>
                <option value="<?= e($status['status_name']) ?>" 
                        <?= ($status ?? '') === $status['status_name'] ? 'selected' : '' ?>>
                    <?= e($status['display_name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">From Date</label>
            <input type="date" name="date_from" class="form-control" 
                   value="<?= e($dateFrom ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="form-label">To Date</label>
            <input type="date" name="date_to" class="form-control" 
                   value="<?= e($dateTo ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="form-label"> </label>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Search
            </button>
        </div>
        <div class="form-group">
            <label class="form-label"> </label>
            <a href="/admin/rides" class="btn btn-secondary">
                <i class="fas fa-times"></i> Clear
            </a>
        </div>
    </form>
</div>

<!-- Rides Table -->
<div class="content-section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 class="section-title">
            <i class="fas fa-list"></i> Rides (<?= number_format($totalRides) ?> total)
        </h2>
        <div style="display: flex; gap: 10px;">
            <button type="button" class="btn btn-success" onclick="exportRides()">
                <i class="fas fa-download"></i> Export
            </button>
            <button type="button" class="btn btn-primary" onclick="refreshRides()">
                <i class="fas fa-sync"></i> Refresh
            </button>
        </div>
    </div>
    
    <?php if (!empty($rides)): ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Driver</th>
                    <th>Vehicle</th>
                    <th>Pickup</th>
                    <th>Destination</th>
                    <th>Status</th>
                    <th>Fare</th>
                    <th>Scheduled</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rides as $ride): ?>
                <tr>
                    <td><strong>#<?= e($ride['id']) ?></strong></td>
                    <td>
                        <div>
                            <strong><?= e($ride['customer_name']) ?></strong><br>
                            <small style="color: #666;"><?= e($ride['customer_email']) ?></small>
                        </div>
                    </td>
                    <td>
                        <?php if ($ride['driver_name']): ?>
                            <div><?= e($ride['driver_name']) ?></div>
                        <?php else: ?>
                            <span style="color: #999;">Unassigned</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($ride['make']): ?>
                            <div><?= e($ride['color'] . ' ' . $ride['make'] . ' ' . $ride['model']) ?></div>
                            <small style="color: #666;"><?= e($ride['license_plate']) ?></small>
                        <?php else: ?>
                            <span style="color: #999;">No vehicle</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="max-width: 150px; overflow: hidden; text-overflow: ellipsis;">
                            <i class="fas fa-map-marker-alt" style="color: var(--success-color);"></i>
                            <?= e($ride['pickup_address']) ?>
                        </div>
                    </td>
                    <td>
                        <div style="max-width: 150px; overflow: hidden; text-overflow: ellipsis;">
                            <i class="fas fa-flag-checkered" style="color: var(--danger-color);"></i>
                            <?= e($ride['destination_address']) ?>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge <?= e($ride['status_name']) ?>">
                            <?= e($ride['display_name']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($ride['total_fare'] > 0): ?>
                            <strong>$<?= number_format($ride['total_fare'], 2) ?></strong>
                            <?php if ($ride['driver_earnings'] > 0): ?>
                                <br><small style="color: #666;">Driver: $<?= number_format($ride['driver_earnings'], 2) ?></small>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="color: #999;">TBD</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div><?= e(date('M j, g:i A', strtotime($ride['scheduled_at']))) ?></div>
                        <?php if ($ride['started_at']): ?>
                            <small style="color: #666;">Started: <?= e(date('g:i A', strtotime($ride['started_at']))) ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                            <button type="button" class="btn btn-sm btn-info" 
                                    onclick="viewRide(<?= e($ride['id']) ?>)"
                                    title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-warning" 
                                    onclick="showStatusModal(<?= e($ride['id']) ?>, '<?= e($ride['status_name']) ?>')"
                                    title="Update Status">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" 
                                    onclick="cancelRide(<?= e($ride['id']) ?>)"
                                    title="Cancel Ride">
                                <i class="fas fa-times"></i>
                            </button>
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
            <a href="?page=<?= $currentPage - 1 ?>&search=<?= urlencode($search ?? '') ?>&status=<?= urlencode($status ?? '') ?>&date_from=<?= urlencode($dateFrom ?? '') ?>&date_to=<?= urlencode($dateTo ?? '') ?>">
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
                <a href="?page=<?= $i ?>&search=<?= urlencode($search ?? '') ?>&status=<?= urlencode($status ?? '') ?>&date_from=<?= urlencode($dateFrom ?? '') ?>&date_to=<?= urlencode($dateTo ?? '') ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        
        <?php if ($currentPage < $totalPages): ?>
            <a href="?page=<?= $currentPage + 1 ?>&search=<?= urlencode($search ?? '') ?>&status=<?= urlencode($status ?? '') ?>&date_from=<?= urlencode($dateFrom ?? '') ?>&date_to=<?= urlencode($dateTo ?? '') ?>">
                Next <i class="fas fa-chevron-right"></i>
            </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <div style="text-align: center; padding: 40px; color: #666;">
        <i class="fas fa-car" style="font-size: 48px; margin-bottom: 20px; color: #ccc;"></i>
        <h3>No rides found</h3>
        <p>Try adjusting your search criteria.</p>
    </div>
    <?php endif; ?>
</div>

<!-- Update Status Modal -->
<div id="statusModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; max-width: 500px; width: 90%;">
        <h3><i class="fas fa-edit"></i> Update Ride Status</h3>
        <form id="statusForm">
            <input type="hidden" name="ride_id" id="statusRideId">
            
            <div class="form-group">
                <label class="form-label">New Status *</label>
                <select class="form-control" name="status_id" id="newStatus" required>
                    <?php foreach ($rideStatuses as $status): ?>
                    <option value="<?= e($status['id']) ?>"><?= e($status['display_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group" id="reasonGroup" style="display: none;">
                <label class="form-label">Reason (required for cancellation)</label>
                <textarea class="form-control" name="reason" id="statusReason" rows="3" 
                          placeholder="Please provide a reason for this status change..."></textarea>
            </div>
            
            <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="hideStatusModal()">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Status</button>
            </div>
        </form>
    </div>
</div>

<script>
// Ride Management JavaScript

// Show status update modal
function showStatusModal(rideId, currentStatus) {
    document.getElementById('statusRideId').value = rideId;
    document.getElementById('newStatus').value = '';
    document.getElementById('statusReason').value = '';
    document.getElementById('reasonGroup').style.display = 'none';
    document.getElementById('statusModal').style.display = 'block';
}

// Hide status modal
function hideStatusModal() {
    document.getElementById('statusModal').style.display = 'none';
    document.getElementById('statusForm').reset();
}

// Handle status change reason visibility
document.getElementById('newStatus').addEventListener('change', function() {
    const reasonGroup = document.getElementById('reasonGroup');
    const reasonField = document.getElementById('statusReason');
    
    // Show reason field for cancellations
    if (this.value === '5') { // Assuming 5 is cancelled status
        reasonGroup.style.display = 'block';
        reasonField.required = true;
    } else {
        reasonGroup.style.display = 'none';
        reasonField.required = false;
    }
});

// View ride details
function viewRide(rideId) {
    window.open(`/admin/ride/${rideId}`, '_blank');
}

// Cancel ride
function cancelRide(rideId) {
    if (!App.confirm('Are you sure you want to cancel this ride? This action cannot be undone.')) {
        return;
    }
    
    const reason = prompt('Please provide a reason for cancellation:');
    if (!reason || reason.trim() === '') {
        App.showAlert('Cancellation reason is required', 'danger');
        return;
    }
    
    App.ajax(`/admin/ride/${rideId}/status`, {
        method: 'POST',
        body: JSON.stringify({
            status_id: 5, // cancelled status
            reason: reason.trim()
        })
    })
    .then(response => {
        App.showAlert('Ride cancelled successfully', 'success');
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        App.showAlert('Failed to cancel ride: ' + error.message, 'danger');
    });
}

// Update ride status
document.getElementById('statusForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const rideId = document.getElementById('statusRideId').value;
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    // Validate reason for cancellations
    if (data.status_id === '5' && (!data.reason || data.reason.trim() === '')) {
        App.showAlert('Cancellation reason is required', 'danger');
        return;
    }
    
    const modal = document.getElementById('statusModal');
    modal.classList.add('loading');
    
    App.ajax(`/admin/ride/${rideId}/status`, {
        method: 'POST',
        body: JSON.stringify(data)
    })
    .then(response => {
        App.showAlert('Ride status updated successfully', 'success');
        hideStatusModal();
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        App.showAlert('Failed to update ride status: ' + error.message, 'danger');
        modal.classList.remove('loading');
    });
});

// Export rides
function exportRides() {
    const params = new URLSearchParams(window.location.search);
    params.set('format', 'csv');
    window.open(`/admin/rides/export?${params.toString()}`, '_blank');
}

// Refresh rides
function refreshRides() {
    location.reload();
}

// Auto-refresh every 2 minutes for active rides
setInterval(function() {
    // Check if there are any active rides visible
    const activeRides = document.querySelectorAll('.status-badge.pending, .status-badge.confirmed, .status-badge.in-progress');
    if (activeRides.length > 0) {
        location.reload();
    }
}, 120000);
</script>

<?php $content = ob_get_clean(); ?>