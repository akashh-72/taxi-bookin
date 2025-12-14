# PHP Ride Sharing Application

A modern PHP application built from scratch with MVC architecture, routing, and responsive design. This ride sharing management system provides functionality for managing users, rides, vehicles, payments, and reviews.

## Features

### Core Application Features
- **MVC Architecture**: Clean separation of concerns with controllers, models, and views
- **Custom Router**: URL routing system with parameter support and middleware
- **Database Integration**: PDO-based database abstraction with query builders
- **Environment Configuration**: `.env` file support for different environments
- **Session Management**: Built-in session handling with flash messages
- **CSRF Protection**: Form token validation for security
- **Form Validation**: Server-side validation for user inputs

### User Management
- **Role-based Access**: Customer, Driver, and Admin roles
- **User Profiles**: Complete user information management
- **Authentication**: Secure password hashing and session management

### Ride Management
- **Ride Tracking**: Complete ride lifecycle from request to completion
- **Real-time Status**: Pending, confirmed, in-progress, completed, cancelled
- **Location Support**: GPS coordinates for pickup and destination
- **Fare Calculation**: Base fare + distance + time + surge pricing
- **Driver Assignment**: Manual and automated driver assignment

### Vehicle Management
- **Fleet Management**: Add, edit, and manage vehicle information
- **Driver Assignment**: Link vehicles to driver accounts
- **Vehicle Status**: Active, inactive, maintenance, suspended states
- **Documentation**: Insurance, registration, and VIN tracking

### Payment System
- **Multiple Payment Methods**: Credit card, PayPal, cash, wallet
- **Transaction Tracking**: Complete payment history and status
- **Refund Support**: Partial and full refund capabilities
- **Commission System**: Configurable driver commission rates

### Review System
- **Mutual Reviews**: Both customers and drivers can review each other
- **Rating System**: 1-5 star rating with comments
- **Public/Private**: Control review visibility
- **Response System**: Drivers can respond to reviews

### User Interface
- **Responsive Design**: Mobile-first CSS framework
- **Modern UI**: Clean, professional interface with icons
- **Interactive Elements**: Dropdowns, modals, and dynamic content
- **Search & Filter**: Real-time search and filtering capabilities

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB 10.2+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Architecture**: MVC Pattern with custom router
- **Security**: CSRF protection, SQL injection prevention, XSS protection

## Project Structure

```
php_app/
├── public/                 # Web server entry point
│   └── index.php          # Main application entry point
├── src/                   # Application source code
│   ├── App.php           # Main application class
│   ├── controllers/      # Application controllers
│   │   ├── Controller.php
│   │   ├── HomeController.php
│   │   ├── UserController.php
│   │   ├── RideController.php
│   │   ├── VehicleController.php
│   │   ├── PaymentController.php
│   │   ├── ReviewController.php
│   │   └── APIController.php
│   ├── models/           # Data models (to be implemented)
│   └── views/            # View classes
│       └── View.php
├── includes/             # Shared PHP files
│   ├── config.php        # Configuration management
│   ├── database.php      # Database connection helper
│   ├── router.php        # URL routing system
│   ├── autoloader.php    # Class autoloader
│   └── helpers.php       # Utility functions
├── templates/            # HTML templates
│   ├── layouts/          # Layout templates
│   │   └── main.php      # Main layout
│   ├── partials/         # Reusable template parts
│   │   ├── header.php    # Navigation header
│   │   └── footer.php    # Page footer
│   ├── home/             # Home page templates
│   ├── users/            # User management templates
│   ├── rides/            # Ride management templates
│   ├── vehicles/         # Vehicle management templates
│   ├── payments/         # Payment templates
│   └── reviews/          # Review templates
├── assets/               # Static assets
│   ├── css/             # Stylesheets
│   │   └── style.css    # Main stylesheet
│   ├── js/              # JavaScript files
│   │   └── main.js      # Main JavaScript
│   └── images/          # Image assets
├── migrations/          # Database migration files
│   ├── 001_create_users_table.sql
│   ├── 002_create_ride_status_table.sql
│   ├── 003_create_vehicles_table.sql
│   ├── 004_create_rides_table.sql
│   ├── 005_create_payments_table.sql
│   └── 006_create_reviews_table.sql
├── seeders/             # Database seeding scripts
│   └── DatabaseSeeder.php
├── .env                 # Environment configuration
├── .gitignore           # Git ignore rules
├── composer.json        # Composer dependencies
└── README.md            # This file
```

## Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.2+
- Web server (Apache, Nginx, or PHP built-in server)
- Composer (optional, for autoloading)

### Quick Start

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd php_app
   ```

2. **Configure environment**
   ```bash
   cp .env.example .env
   # Edit .env file with your database and application settings
   ```

3. **Import database migrations**
   ```bash
   # Import all migration files in order
   mysql -u your_username -p your_database_name < migrations/001_create_users_table.sql
   mysql -u your_username -p your_database_name < migrations/002_create_ride_status_table.sql
   mysql -u your_username -p your_database_name < migrations/003_create_vehicles_table.sql
   mysql -u your_username -p your_database_name < migrations/004_create_rides_table.sql
   mysql -u your_username -p your_database_name < migrations/005_create_payments_table.sql
   mysql -u your_username -p your_database_name < migrations/006_create_reviews_table.sql
   ```

4. **Seed sample data**
   ```bash
   php seeders/DatabaseSeeder.php
   ```

5. **Start the development server**
   ```bash
   # Using PHP built-in server
   php -S localhost:8000 -t public
   
   # Or using Apache/Nginx with document root pointing to public/
   ```

6. **Access the application**
   - Open your browser and navigate to `http://localhost:8000`
   - Default login credentials (from seeder):
     - Admin: admin@example.com / admin123
     - Driver: jane.smith@example.com / password123
     - Customer: john.doe@example.com / password123

### Database Import Instructions

**Method 1: Using MySQL Command Line**
```bash
# Import all migrations individually (recommended)
mysql -u username -p database_name < migrations/001_create_users_table.sql
mysql -u username -p database_name < migrations/002_create_ride_status_table.sql
mysql -u username -p database_name < migrations/003_create_vehicles_table.sql
mysql -u username -p database_name < migrations/004_create_rides_table.sql
mysql -u username -p database_name < migrations/005_create_payments_table.sql
mysql -u username -p database_name < migrations/006_create_reviews_table.sql
```

**Method 2: Using MySQL Workbench/phpMyAdmin**
1. Create a new database named `php_app`
2. Import each SQL file in numerical order (001, 002, 003, etc.)
3. Run the seeder to populate with sample data

**Method 3: Using Docker**
```bash
# Create MySQL container
docker run --name mysql-php-app -e MYSQL_ROOT_PASSWORD=password -e MYSQL_DATABASE=php_app -d mysql:8.0

# Import migrations
docker exec -i mysql-php-app mysql -uroot -ppassword php_app < migrations/001_create_users_table.sql
docker exec -i mysql-php-app mysql -uroot -ppassword php_app < migrations/002_create_ride_status_table.sql
docker exec -i mysql-php-app mysql -uroot -ppassword php_app < migrations/003_create_vehicles_table.sql
docker exec -i mysql-php-app mysql -uroot -ppassword php_app < migrations/004_create_rides_table.sql
docker exec -i mysql-php-app mysql -uroot -ppassword php_app < migrations/005_create_payments_table.sql
docker exec -i mysql-php-app mysql -uroot -ppassword php_app < migrations/006_create_reviews_table.sql
```

## Configuration

### Environment Variables (.env file)

```env
# Application Configuration
APP_NAME="PHP Ride Sharing App"
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost

# Database Configuration
DB_HOST=localhost
DB_PORT=3306
DB_NAME=php_app
DB_USERNAME=root
DB_PASSWORD=

# Security Configuration
SESSION_LIFETIME=120
CSRF_TOKEN_LIFETIME=3600
```

### Database Configuration

The application supports MySQL 5.7+ and MariaDB 10.2+. The database schema includes:

- **users**: User accounts with role-based access
- **ride_status**: Predefined ride status values
- **vehicles**: Vehicle fleet management
- **rides**: Complete ride information with fare calculation
- **payments**: Transaction and payment tracking
- **reviews**: Mutual review system between users

## API Endpoints

### Public API Routes
- `GET /api/users` - Get all users
- `GET /api/rides` - Get all rides
- `GET /api/vehicles` - Get all vehicles

### Web Interface Routes
- `GET /` - Home page
- `GET /users` - User management
- `GET /rides` - Ride management
- `GET /vehicles` - Vehicle management
- `GET /payments` - Payment management
- `GET /reviews` - Review management

## Development

### Adding New Controllers
1. Create a new controller class in `src/controllers/`
2. Extend the base `Controller` class
3. Implement your controller methods
4. Add routes in `src/App.php`

### Creating New Views
1. Create template files in `templates/` directory
2. Use the existing layout structure
3. Access data using the provided variables
4. Use helper functions for URLs, assets, etc.

### Database Modifications
1. Create new migration files in `migrations/` directory
2. Follow the naming convention (001, 002, etc.)
3. Include proper indexes and foreign key constraints
4. Update the seeder if needed

### Styling
- Main stylesheet: `assets/css/style.css`
- Uses CSS custom properties for theming
- Responsive design with mobile-first approach
- Font Awesome icons included

## Security Features

- **CSRF Protection**: All forms include CSRF tokens
- **SQL Injection Prevention**: Using prepared statements
- **XSS Protection**: Output escaping with `e()` helper function
- **Password Hashing**: Using PHP's `password_hash()` function
- **Session Security**: Secure session configuration
- **Input Validation**: Server-side validation for all inputs

## Performance Features

- **Efficient Database Queries**: Indexed columns and optimized queries
- **Minimal Dependencies**: No heavy frameworks, fast loading
- **Responsive Images**: Optimized image loading
- **CSS/JS Minification**: Ready for production optimization
- **Caching Headers**: Configurable caching strategy

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+
- Mobile browsers (iOS Safari, Chrome Mobile)

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open source and available under the [MIT License](LICENSE).

## Support

For support, please open an issue in the GitHub repository or contact the development team.

## Changelog

### v1.0.0
- Initial release
- MVC architecture implementation
- Complete CRUD operations for all entities
- Responsive UI with Bootstrap-like design
- Database migrations and seeders
- API endpoints for AJAX functionality
- Security features (CSRF, XSS, SQL injection prevention)