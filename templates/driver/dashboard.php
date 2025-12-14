<?php include '../templates/layouts/dashboard.php'; ?>

<?php ob_start(); ?>

<div class="dashboard-header">
    <h1><i class="fas fa-car"></i> Driver Dashboard</h1>
    <p>Welcome back! Here's your ride overview.</p>
</div>

<!-- Driver Stats -->
<div class="dashboard-stats">
    <div class="stat-card">
        <h3>Today's Rides</h3>
        <p class="stat-value"><?= e($driverStats['today_rides'] ?? 0) ?></p>
    </div>
    <div class="stat-card success">
        <h3>Completed Today</h3>
        <p class="stat-value"><?= e($driverStats['completed_rides'] ?? 0) ?></p>
    </div>
    <div class="stat-card warning">
        <h3>Today's Earnings</h3>
        <p class="stat-value">$<?= number_format($driverStats['today_earnings'] ?? 0, 2) ?></p>
    </div>
    <div class="stat-card">
        <h3>Weekly Earnings</h3>
        <p class="stat-value">$<?= number_format($driverStats['week_earnings'] ?? 0, 2) ?></p>
    </div>
</div>

<!-- Location Status -->
<div class="location-status <?= $driverStats['current_location'] ? 'active' : 'inactive' ?>">
    <div class="location-indicator <?= $driverStats['current_location'] ? 'active' : 'inactive' ?>"></div>
    <div>
        <strong>Location Tracking</strong><br>
        <?php if ($driverStats['current_location']): ?>
            <small>Last updated: <?= e(date('M j, g:i A', strtotime($driverStats['current_location']['updated_at']))) ?></small>
        <?php else: ?>
            <small>No location data available</small>
        <?php endif; ?>
    </div>
    <button type="button" class="btn btn-sm btn-primary" onclick="updateLocation()">
        <i class="fas fa-map-marker-alt"></i> Update Location
    </button>
</div>

<!-- Active Rides -->
<?php if (!empty($activeRides)): ?>
<div class="content-section">
    <h2 class="section-title">
        <i class="fas fa-play-circle"></i> Active Rides (<?= count($activeRides) ?>)
    </h2>
    <div class="rides-grid">
        <?php foreach ($activeRides as $ride): ?>
        <div class="ride-card" data-ride-id="<?= e($ride['id']) ?>">
            <div class="ride-card-header">
                <span class="ride-id">#<?= e($ride['id']) ?></span>
                <span class="status-badge <?= e($ride['status_name']) ?>">
                    <?= e($ride['display_name']) ?>
                </span>
            </div>
            
            <div class="ride-details">
                <div class="detail-row">
                    <span class="detail-label">Customer:</span>
                    <span class="detail-value"><?= e($ride['customer_name']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value"><?= e($ride['customer_phone']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Vehicle:</span>
                    <span class="detail-value"><?= e($ride['color'] . ' ' . $ride['make'] . ' ' . $ride['model'] . ' (' . $ride['license_plate'] . ')') ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Pickup:</span>
                    <span class="detail-value"><?= e($ride['pickup_address']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Destination:</span>
                    <span class="detail-value"><?= e($ride['destination_address']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Scheduled:</span>
                    <span class="detail-value"><?= e(date('M j, g:i A', strtotime($ride['scheduled_at']))) ?></span>
                </div>
                <?php if ($ride['started_at']): ?>
                <div class="detail-row">
                    <span class="detail-label">Started:</span>
                    <span class="detail-value"><?= e(date('M j, g:i A', strtotime($ride['started_at']))) ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="ride-actions">
                <?php if ($ride['status_name'] === 'confirmed'): ?>
                <button type="button" class="btn btn-warning btn-sm" onclick="startRide(<?= e($ride['id']) ?>)">
                    <i class="fas fa-play"></i> Start Ride
                </button>
                <?php elseif ($ride['status_name'] === 'in_progress'): ?>
                <button type="button" class="btn btn-success btn-sm" onclick="showCompleteModal(<?= e($ride['id']) ?>)">
                    <i class="fas fa-check"></i> Complete Ride
                </button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Upcoming Rides -->
<?php if (!empty($upcomingRides)): ?>
<div class="content-section">
    <h2 class="section-title">
        <i class="fas fa-clock"></i> Upcoming Rides (<?= count($upcomingRides) ?>)
    </h2>
    <div class="rides-grid">
        <?php foreach ($upcomingRides as $ride): ?>
        <div class="ride-card" data-ride-id="<?= e($ride['id']) ?>">
            <div class="ride-card-header">
                <span class="ride-id">#<?= e($ride['id']) ?></span>
                <span class="status-badge <?= e($ride['status_name']) ?>">
                    <?= e($ride['display_name']) ?>
                </span>
            </div>
            
            <div class="ride-details">
                <div class="detail-row">
                    <span class="detail-label">Customer:</span>
                    <span class="detail-value"><?= e($ride['customer_name']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value"><?= e($ride['customer_phone']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Vehicle:</span>
                    <span class="detail-value"><?= e($ride['color'] . ' ' . $ride['make'] . ' ' . $ride['model'] . ' (' . $ride['license_plate'] . ')') ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Pickup:</span>
                    <span class="detail-value"><?= e($ride['pickup_address']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Destination:</span>
                    <span class="detail-value"><?= e($ride['destination_address']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Scheduled:</span>
                    <span class="detail-value"><?= e(date('M j, g:i A', strtotime($ride['scheduled_at']))) ?></span>
                </div>
            </div>
            
            <div class="ride-actions">
                <?php if ($ride['status_name'] === 'pending'): ?>
                <button type="button" class="btn btn-primary btn-sm" onclick="acceptRide(<?= e($ride['id']) ?>)">
                    <i class="fas fa-check"></i> Accept Ride
                </button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Recent Completed Rides -->
<?php if (!empty($completedRides)): ?>
<div class="content-section">
    <h2 class="section-title">
        <i class="fas fa-check-circle"></i> Recent Completed Rides
    </h2>
    <div class="rides-grid">
        <?php foreach ($completedRides as $ride): ?>
        <div class="ride-card">
            <div class="ride-card-header">
                <span class="ride-id">#<?= e($ride['id']) ?></span>
                <span class="status-badge completed">Completed</span>
            </div>
            
            <div class="ride-details">
                <div class="detail-row">
                    <span class="detail-label">Customer:</span>
                    <span class="detail-value"><?= e($ride['customer_name']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">From:</span>
                    <span class="detail-value"><?= e($ride['pickup_address']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">To:</span>
                    <span class="detail-value"><?= e($ride['destination_address']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Fare:</span>
                    <span class="detail-value">$<?= number_format($ride['total_fare'] ?? 0, 2) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Completed:</span>
                    <span class="detail-value"><?= e($ride['completed_at'] ? date('M j, g:i A', strtotime($ride['completed_at'])) : 'N/A') ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Complete Ride Modal -->
<div id="completeModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; max-width: 500px; width: 90%;">
        <h3><i class="fas fa-check"></i> Complete Ride</h3>
        <form id="completeRideForm">
            <input type="hidden" id="completeRideId" name="ride_id">
            
            <div class="form-group">
                <label class="form-label">Distance (km)</label>
                <input type="number" class="form-control" name="actual_distance" step="0.1" min="0" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Duration (minutes)</label>
                <input type="number" class="form-control" name="actual_duration" min="0" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Total Fare ($)</label>
                <input type="number" class="form-control" name="total_fare" step="0.01" min="0" required>
            </div>
            
            <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="hideCompleteModal()">Cancel</button>
                <button type="submit" class="btn btn-success">Complete Ride</button>
            </div>
        </form>
    </div>
</div>

<script>
// Driver Dashboard JavaScript

// Update driver location
function updateLocation() {
    if (!navigator.geolocation) {
        App.showAlert('Geolocation is not supported by this browser', 'danger');
        return;
    }
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            const data = {
                latitude: position.coords.latitude,
                longitude: position.coords.longitude,
                altitude: position.coords.altitude,
                speed: position.coords.speed,
                heading: position.coords.heading,
                accuracy: position.coords.accuracy
            };
            
            App.ajax('/driver/location', {
                method: 'POST',
                body: JSON.stringify(data)
            })
            .then(response => {
                App.showAlert('Location updated successfully!', 'success');
                // Refresh the page to show updated location
                setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                App.showAlert('Failed to update location: ' + error.message, 'danger');
            });
        },
        function(error) {
            let message = 'Failed to get location: ';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    message += 'Location access denied by user.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    message += 'Location information unavailable.';
                    break;
                case error.TIMEOUT:
                    message += 'Location request timed out.';
                    break;
                default:
                    message += 'An unknown error occurred.';
                    break;
            }
            App.showAlert(message, 'danger');
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 60000
        }
    );
}

// Accept ride
function acceptRide(rideId) {
    if (!App.confirm('Are you sure you want to accept this ride?')) {
        return;
    }
    
    const rideCard = document.querySelector(`[data-ride-id="${rideId}"]`);
    rideCard.classList.add('loading');
    
    App.ajax(`/driver/ride/${rideId}/accept`, {
        method: 'POST'
    })
    .then(response => {
        App.showAlert('Ride accepted successfully!', 'success');
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        App.showAlert('Failed to accept ride: ' + error.message, 'danger');
        rideCard.classList.remove('loading');
    });
}

// Start ride
function startRide(rideId) {
    if (!App.confirm('Are you sure you want to start this ride?')) {
        return;
    }
    
    const rideCard = document.querySelector(`[data-ride-id="${rideId}"]`);
    rideCard.classList.add('loading');
    
    App.ajax(`/driver/ride/${rideId}/start`, {
        method: 'POST'
    })
    .then(response => {
        App.showAlert('Ride started successfully!', 'success');
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        App.showAlert('Failed to start ride: ' + error.message, 'danger');
        rideCard.classList.remove('loading');
    });
}

// Show complete ride modal
function showCompleteModal(rideId) {
    document.getElementById('completeRideId').value = rideId;
    document.getElementById('completeModal').style.display = 'block';
}

// Hide complete ride modal
function hideCompleteModal() {
    document.getElementById('completeModal').style.display = 'none';
    document.getElementById('completeRideForm').reset();
}

// Complete ride
document.getElementById('completeRideForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const rideId = document.getElementById('completeRideId').value;
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    // Validate numeric fields
    if (isNaN(data.actual_distance) || isNaN(data.actual_duration) || isNaN(data.total_fare)) {
        App.showAlert('Please enter valid numeric values for all fields', 'danger');
        return;
    }
    
    const modal = document.getElementById('completeModal');
    modal.classList.add('loading');
    
    App.ajax(`/driver/ride/${rideId}/complete`, {
        method: 'POST',
        body: JSON.stringify(data)
    })
    .then(response => {
        App.showAlert(`Ride completed successfully! Earnings: $${response.driver_earnings.toFixed(2)}`, 'success');
        hideCompleteModal();
        setTimeout(() => location.reload(), 2000);
    })
    .catch(error => {
        App.showAlert('Failed to complete ride: ' + error.message, 'danger');
        modal.classList.remove('loading');
    });
});

// Auto-refresh dashboard every 30 seconds
setInterval(function() {
    // Only refresh if no modals are open
    if (document.getElementById('completeModal').style.display === 'none') {
        location.reload();
    }
}, 30000);

// Handle page visibility change
document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
        // Page became visible, refresh to get latest data
        setTimeout(() => location.reload(), 1000);
    }
});
</script>

<?php $content = ob_get_clean(); ?>