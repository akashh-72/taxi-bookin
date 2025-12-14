<?php
/**
 * Main Application Class
 */

class App {
    private $router;

    public function __construct() {
        $this->router = new Router();
        $this->setupRoutes();
    }

    private function setupRoutes() {
        // Home page
        $this->router->get('/', 'HomeController@index');
        $this->router->get('/home', 'HomeController@index');
        
        // User routes
        $this->router->get('/users', 'UserController@index');
        $this->router->get('/users/create', 'UserController@create');
        $this->router->post('/users', 'UserController@store');
        $this->router->get('/users/{id}', 'UserController@show');
        $this->router->get('/users/{id}/edit', 'UserController@edit');
        $this->router->post('/users/{id}', 'UserController@update');
        $this->router->post('/users/{id}/delete', 'UserController@delete');
        
        // Ride routes
        $this->router->get('/rides', 'RideController@index');
        $this->router->get('/rides/create', 'RideController@create');
        $this->router->post('/rides', 'RideController@store');
        $this->router->get('/rides/{id}', 'RideController@show');
        $this->router->get('/rides/{id}/edit', 'RideController@edit');
        $this->router->post('/rides/{id}', 'RideController@update');
        $this->router->post('/rides/{id}/delete', 'RideController@delete');
        
        // Vehicle routes
        $this->router->get('/vehicles', 'VehicleController@index');
        $this->router->get('/vehicles/create', 'VehicleController@create');
        $this->router->post('/vehicles', 'VehicleController@store');
        $this->router->get('/vehicles/{id}', 'VehicleController@show');
        $this->router->get('/vehicles/{id}/edit', 'VehicleController@edit');
        $this->router->post('/vehicles/{id}', 'VehicleController@update');
        $this->router->post('/vehicles/{id}/delete', 'VehicleController@delete');
        
        // Payment routes
        $this->router->get('/payments', 'PaymentController@index');
        $this->router->get('/payments/create', 'PaymentController@create');
        $this->router->post('/payments', 'PaymentController@store');
        $this->router->get('/payments/{id}', 'PaymentController@show');
        $this->router->get('/payments/{id}/edit', 'PaymentController@edit');
        $this->router->post('/payments/{id}', 'PaymentController@update');
        $this->router->post('/payments/{id}/delete', 'PaymentController@delete');
        
        // Review routes
        $this->router->get('/reviews', 'ReviewController@index');
        $this->router->get('/reviews/create', 'ReviewController@create');
        $this->router->post('/reviews', 'ReviewController@store');
        $this->router->get('/reviews/{id}', 'ReviewController@show');
        $this->router->get('/reviews/{id}/edit', 'ReviewController@edit');
        $this->router->post('/reviews/{id}', 'ReviewController@update');
        $this->router->post('/reviews/{id}/delete', 'ReviewController@delete');
        
        // Driver Dashboard routes
        $this->router->get('/driver/dashboard', 'DriverDashboardController@index');
        $this->router->post('/driver/location', 'DriverDashboardController@updateLocation');
        $this->router->post('/driver/ride/{id}/accept', 'DriverDashboardController@acceptRide');
        $this->router->post('/driver/ride/{id}/start', 'DriverDashboardController@startRide');
        $this->router->post('/driver/ride/{id}/complete', 'DriverDashboardController@completeRide');
        
        // Admin Panel routes
        $this->router->get('/admin', 'AdminController@index');
        $this->router->get('/admin/dashboard', 'AdminController@index');
        $this->router->get('/admin/users', 'AdminController@users');
        $this->router->get('/admin/rides', 'AdminController@rides');
        $this->router->get('/admin/payments', 'AdminController@payments');
        $this->router->get('/admin/reviews', 'AdminController@reviews');
        $this->router->get('/admin/metrics', 'AdminController@metrics');
        $this->router->post('/admin/ride/{id}/status', 'AdminController@updateRideStatus');
        $this->router->post('/admin/payment/{id}/refund', 'AdminController@refundPayment');
        
        // API routes for AJAX
        $this->router->get('/api/users', 'APIController@users');
        $this->router->get('/api/rides', 'APIController@rides');
        $this->router->get('/api/vehicles', 'APIController@vehicles');
    }

    public function handleRequest() {
        try {
            $method = $_SERVER['REQUEST_METHOD'];
            $uri = $_SERVER['REQUEST_URI'];
            
            $response = $this->router->dispatch($method, $uri);
            
            if ($response instanceof View) {
                $response->render();
            } elseif (is_string($response)) {
                echo $response;
            } elseif (is_array($response)) {
                header('Content-Type: application/json');
                echo json_encode($response);
            }
            
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }

    private function handleError($exception) {
        if (config('app.debug', false)) {
            echo "<h1>Error</h1>";
            echo "<p><strong>Message:</strong> " . $exception->getMessage() . "</p>";
            echo "<p><strong>File:</strong> " . $exception->getFile() . "</p>";
            echo "<p><strong>Line:</strong> " . $exception->getLine() . "</p>";
            echo "<pre>" . $exception->getTraceAsString() . "</pre>";
        } else {
            http_response_code(500);
            echo "Internal Server Error";
        }
    }

    public function getRouter() {
        return $this->router;
    }
}