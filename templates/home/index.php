<div class="container">
    <div class="row">
        <div class="col">
            <div class="text-center mb-4">
                <h1><i class="fas fa-car text-primary"></i> Welcome to PHP App</h1>
                <p class="lead">Your PHP application is successfully running!</p>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Users</h5>
                    <p class="card-text">Manage application users with different roles</p>
                    <a href="<?= url('/users') ?>" class="btn btn-primary">View Users</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-route fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Rides</h5>
                    <p class="card-text">Track and manage ride requests and completions</p>
                    <a href="<?= url('/rides') ?>" class="btn btn-success">View Rides</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-car fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Vehicles</h5>
                    <p class="card-text">Manage vehicle fleet and driver assignments</p>
                    <a href="<?= url('/vehicles') ?>" class="btn btn-info">View Vehicles</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-credit-card fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Payments</h5>
                    <p class="card-text">Monitor payment transactions and status</p>
                    <a href="<?= url('/payments') ?>" class="btn btn-warning">View Payments</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Application Features</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success"></i> Responsive design with mobile support</li>
                        <li><i class="fas fa-check text-success"></i> MVC architecture with custom router</li>
                        <li><i class="fas fa-check text-success"></i> Database integration with PDO</li>
                        <li><i class="fas fa-check text-success"></i> CSRF protection and form validation</li>
                        <li><i class="fas fa-check text-success"></i> Session management and flash messages</li>
                        <li><i class="fas fa-check text-success"></i> Environment configuration (.env support)</li>
                        <li><i class="fas fa-check text-success"></i> AJAX API endpoints</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Stats</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <h3 class="text-primary">3</h3>
                            <p>Users</p>
                        </div>
                        <div class="col">
                            <h3 class="text-success">2</h3>
                            <p>Active Rides</p>
                        </div>
                        <div class="col">
                            <h3 class="text-info">2</h3>
                            <p>Vehicles</p>
                        </div>
                        <div class="col">
                            <h3 class="text-warning">2</h3>
                            <p>Payments</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">System Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>PHP Version:</strong> <?= phpversion() ?></p>
                            <p><strong>Server Software:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' ?></p>
                            <p><strong>Document Root:</strong> <?= $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown' ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Application Name:</strong> <?= config('app.name', 'PHP App') ?></p>
                            <p><strong>Environment:</strong> <?= config('app.env', 'development') ?></p>
                            <p><strong>Debug Mode:</strong> <?= config('app.debug', false) ? 'Enabled' : 'Disabled' ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>