<header class="header">
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <a href="<?= url('/') ?>" class="brand-link">
                    <i class="fas fa-car"></i>
                    <span><?= config('app.name', 'PHP App') ?></span>
                </a>
            </div>
            
            <div class="navbar-menu">
                <a href="<?= url('/') ?>" class="nav-link <?= $_SERVER['REQUEST_URI'] === '/' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Home
                </a>
                
                <div class="nav-dropdown">
                    <button class="nav-link dropdown-toggle">
                        <i class="fas fa-users"></i> Users
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= url('/users') ?>" class="dropdown-item">All Users</a>
                        <a href="<?= url('/users/create') ?>" class="dropdown-item">Create User</a>
                    </div>
                </div>
                
                <div class="nav-dropdown">
                    <button class="nav-link dropdown-toggle">
                        <i class="fas fa-route"></i> Rides
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= url('/rides') ?>" class="dropdown-item">All Rides</a>
                        <a href="<?= url('/rides/create') ?>" class="dropdown-item">Create Ride</a>
                    </div>
                </div>
                
                <div class="nav-dropdown">
                    <button class="nav-link dropdown-toggle">
                        <i class="fas fa-car"></i> Vehicles
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= url('/vehicles') ?>" class="dropdown-item">All Vehicles</a>
                        <a href="<?= url('/vehicles/create') ?>" class="dropdown-item">Create Vehicle</a>
                    </div>
                </div>
                
                <div class="nav-dropdown">
                    <button class="nav-link dropdown-toggle">
                        <i class="fas fa-credit-card"></i> Payments
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= url('/payments') ?>" class="dropdown-item">All Payments</a>
                        <a href="<?= url('/payments/create') ?>" class="dropdown-item">Create Payment</a>
                    </div>
                </div>
                
                <div class="nav-dropdown">
                    <button class="nav-link dropdown-toggle">
                        <i class="fas fa-star"></i> Reviews
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= url('/reviews') ?>" class="dropdown-item">All Reviews</a>
                        <a href="<?= url('/reviews/create') ?>" class="dropdown-item">Create Review</a>
                    </div>
                </div>
            </div>
            
            <div class="navbar-toggle">
                <button class="toggle-btn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>
</header>