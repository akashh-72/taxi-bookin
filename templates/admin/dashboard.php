<?php include '../templates/layouts/dashboard.php'; ?>

<?php ob_start(); ?>

<div class="dashboard-header">
    <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
    <p>System overview and key metrics</p>
</div>

<!-- Key Stats -->
<div class="dashboard-stats">
    <div class="stat-card">
        <h3>Total Users</h3>
        <p class="stat-value"><?= e($dashboardStats['users']['total'] ?? 0) ?></p>
        <small>
            Customers: <?= e($dashboardStats['users']['customers'] ?? 0) ?> | 
            Drivers: <?= e($dashboardStats['users']['drivers'] ?? 0) ?> | 
            Admins: <?= e($dashboardStats['users']['admins'] ?? 0) ?>
        </small>
    </div>
    <div class="stat-card success">
        <h3>Today's Rides</h3>
        <p class="stat-value"><?= e($dashboardStats['today']['total_rides'] ?? 0) ?></p>
        <small>Completed: <?= e($dashboardStats['today']['completed_rides'] ?? 0) ?></small>
    </div>
    <div class="stat-card warning">
        <h3>Today's Revenue</h3>
        <p class="stat-value">$<?= number_format($dashboardStats['today']['total_revenue'] ?? 0, 2) ?></p>
        <small>Driver Payouts: $<?= number_format($dashboardStats['today']['driver_payouts'] ?? 0, 2) ?></small>
    </div>
    <div class="stat-card">
        <h3>Active Drivers</h3>
        <p class="stat-value"><?= e($dashboardStats['active_drivers'] ?? 0) ?></p>
        <small>Currently on rides</small>
    </div>
</div>

<!-- Charts and Analytics -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
    <!-- Weekly Revenue Chart -->
    <div class="content-section">
        <h2 class="section-title">
            <i class="fas fa-chart-line"></i> Weekly Revenue Trend
        </h2>
        <div style="height: 300px; display: flex; align-items: end; justify-content: space-around; padding: 20px;">
            <?php if (!empty($dashboardStats['weekly_revenue'])): ?>
                <?php foreach ($dashboardStats['weekly_revenue'] as $day): ?>
                <div style="text-align: center;">
                    <div style="background: var(--primary-color); width: 40px; height: <?= max(20, ($day['revenue'] / max(array_column($dashboardStats['weekly_revenue'], 'revenue'))) * 200) ?>px; margin-bottom: 10px; border-radius: 4px 4px 0 0;"></div>
                    <div style="font-size: 12px; color: #666;">
                        <?= e(date('M j', strtotime($day['date']))) ?><br>
                        $<?= number_format($day['revenue'], 0) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="color: #666; text-align: center;">No revenue data available</div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- System Health -->
    <div class="content-section">
        <h2 class="section-title">
            <i class="fas fa-server"></i> System Health
        </h2>
        <div style="margin-bottom: 15px;">
            <strong>Database Size:</strong> <?= e($systemHealth['database_size'] ?? 'Unknown') ?> MB
        </div>
        <div>
            <strong>Table Statistics:</strong>
            <?php if (!empty($systemHealth['table_stats'])): ?>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <?php foreach (array_slice($systemHealth['table_stats'], 0, 5) as $table): ?>
                    <li><?= e($table['table_name']) ?>: <?= number_format($table['table_rows']) ?> rows</li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div style="color: #666; margin-top: 10px;">No table data available</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Active Drivers and Recent Rides -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- Active Drivers -->
    <div class="content-section">
        <h2 class="section-title">
            <i class="fas fa-users"></i> Active Drivers
        </h2>
        <?php if (!empty($activeDrivers)): ?>
            <div style="max-height: 400px; overflow-y: auto;">
                <?php foreach ($activeDrivers as $driver): ?>
                <div style="padding: 10px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong><?= e($driver['name']) ?></strong><br>
                        <small style="color: #666;"><?= e($driver['email']) ?></small><br>
                        <small style="color: #666;">Active rides: <?= e($driver['active_rides']) ?></small>
                    </div>
                    <div style="text-align: right;">
                        <?php if ($driver['latitude'] && $driver['longitude']): ?>
                            <span style="color: var(--success-color);">
                                <i class="fas fa-map-marker-alt"></i> 
                                <?= e(date('g:i A', strtotime($driver['location_updated']))) ?>
                            </span>
                        <?php else: ?>
                            <span style="color: #666;">No location</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="color: #666; text-align: center; padding: 40px;">No active drivers</div>
        <?php endif; ?>
    </div>
    
    <!-- Recent Rides -->
    <div class="content-section">
        <h2 class="section-title">
            <i class="fas fa-history"></i> Recent Rides
        </h2>
        <?php if (!empty($recentRides)): ?>
            <div style="max-height: 400px; overflow-y: auto;">
                <?php foreach ($recentRides as $ride): ?>
                <div style="padding: 10px; border-bottom: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 5px;">
                        <strong>#<?= e($ride['id']) ?> - <?= e($ride['customer_name']) ?></strong>
                        <span class="status-badge <?= e($ride['status_name']) ?>"><?= e($ride['status_display']) ?></span>
                    </div>
                    <div style="font-size: 14px; color: #666;">
                        <div><i class="fas fa-map-marker-alt"></i> <?= e($ride['pickup_address']) ?></div>
                        <div><i class="fas fa-flag-checkered"></i> <?= e($ride['destination_address']) ?></div>
                        <?php if ($ride['driver_name']): ?>
                        <div><i class="fas fa-user"></i> Driver: <?= e($ride['driver_name']) ?></div>
                        <?php endif; ?>
                        <div><i class="fas fa-clock"></i> <?= e(date('M j, g:i A', strtotime($ride['created_at']))) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="color: #666; text-align: center; padding: 40px;">No recent rides</div>
        <?php endif; ?>
    </div>
</div>

<!-- Quick Actions -->
<div class="content-section">
    <h2 class="section-title">
        <i class="fas fa-bolt"></i> Quick Actions
    </h2>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="/admin/users" class="btn btn-primary">
            <i class="fas fa-users"></i> Manage Users
        </a>
        <a href="/admin/rides" class="btn btn-success">
            <i class="fas fa-car"></i> View All Rides
        </a>
        <a href="/admin/payments" class="btn btn-warning">
            <i class="fas fa-credit-card"></i> Payment Management
        </a>
        <a href="/admin/reviews" class="btn btn-info">
            <i class="fas fa-star"></i> Review Management
        </a>
        <a href="/admin/metrics" class="btn btn-secondary">
            <i class="fas fa-chart-bar"></i> Detailed Metrics
        </a>
    </div>
</div>

<script>
// Auto-refresh dashboard every 60 seconds
setInterval(function() {
    location.reload();
}, 60000);

// Update system health every 30 seconds
setInterval(function() {
    // You could implement AJAX calls to update specific sections
    // without refreshing the entire page
}, 30000);
</script>

<?php $content = ob_get_clean(); ?>