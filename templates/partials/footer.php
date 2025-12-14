<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h4>About</h4>
                <p>A modern PHP application built with routing, MVC pattern, and responsive design.</p>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('/') ?>">Home</a></li>
                    <li><a href="<?= url('/users') ?>">Users</a></li>
                    <li><a href="<?= url('/rides') ?>">Rides</a></li>
                    <li><a href="<?= url('/vehicles') ?>">Vehicles</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Contact</h4>
                <p><i class="fas fa-envelope"></i> info@phpapp.com</p>
                <p><i class="fas fa-phone"></i> (555) 123-4567</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>© <?= date('Y') ?> <?= config('app.name', 'PHP App') ?>. All rights reserved.</p>
        </div>
    </div>
</footer>