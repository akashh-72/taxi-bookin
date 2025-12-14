<?php
/**
 * Database Seeder
 * Run this script to populate the database with sample data
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

class Seeder {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function seedAll() {
        try {
            $this->db->beginTransaction();
            
            echo "Starting database seeding...\n";
            
            $this->seedUsers();
            $this->seedRideStatus();
            $this->seedVehicles();
            $this->seedRides();
            $this->seedPayments();
            $this->seedReviews();
            
            $this->db->commit();
            
            echo "Database seeded successfully!\n";
        } catch (Exception $e) {
            $this->db->rollback();
            echo "Seeding failed: " . $e->getMessage() . "\n";
            exit(1);
        }
    }

    private function seedUsers() {
        echo "Seeding users...\n";
        
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'customer',
                'phone' => '+1234567890',
                'address' => '123 Main St, Springfield, IL 62701'
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'driver',
                'phone' => '+1234567891',
                'address' => '456 Oak Ave, Springfield, IL 62702'
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'phone' => '+1234567892',
                'address' => '789 Pine St, Springfield, IL 62703'
            ],
            [
                'name' => 'Alice Johnson',
                'email' => 'alice.johnson@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'customer',
                'phone' => '+1234567893',
                'address' => '321 Elm St, Springfield, IL 62704'
            ],
            [
                'name' => 'Bob Wilson',
                'email' => 'bob.wilson@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'driver',
                'phone' => '+1234567894',
                'address' => '654 Maple Dr, Springfield, IL 62705'
            ]
        ];

        foreach ($users as $user) {
            $this->db->insert('users', $user);
        }
        
        echo "Users seeded: " . count($users) . "\n";
    }

    private function seedRideStatus() {
        echo "Seeding ride status...\n";
        
        $statuses = [
            ['status_name' => 'pending', 'description' => 'Ride has been requested but not yet assigned'],
            ['status_name' => 'confirmed', 'description' => 'Ride has been confirmed with a driver'],
            ['status_name' => 'in_progress', 'description' => 'Ride is currently in progress'],
            ['status_name' => 'completed', 'description' => 'Ride has been completed successfully'],
            ['status_name' => 'cancelled', 'description' => 'Ride has been cancelled'],
            ['status_name' => 'no_show', 'description' => 'Customer did not show up for the ride']
        ];

        foreach ($statuses as $status) {
            $this->db->insert('ride_status', $status);
        }
        
        echo "Ride status seeded: " . count($statuses) . "\n";
    }

    private function seedVehicles() {
        echo "Seeding vehicles...\n";
        
        $vehicles = [
            [
                'user_id' => 2, // Jane Smith
                'make' => 'Toyota',
                'model' => 'Camry',
                'year' => 2020,
                'license_plate' => 'ABC-123',
                'capacity' => 4,
                'color' => 'Silver',
                'vin' => '1HGBH41JXMN109186',
                'insurance_info' => 'State Farm - Policy #: SF-123456789',
                'registration_expiry' => '2025-06-15',
                'status' => 'active'
            ],
            [
                'user_id' => 5, // Bob Wilson
                'make' => 'Honda',
                'model' => 'Civic',
                'year' => 2019,
                'license_plate' => 'XYZ-789',
                'capacity' => 4,
                'color' => 'Blue',
                'vin' => '2HGBH41JXMN109187',
                'insurance_info' => 'Allstate - Policy #: AS-987654321',
                'registration_expiry' => '2024-12-20',
                'status' => 'active'
            ],
            [
                'user_id' => 2, // Jane Smith
                'make' => 'Ford',
                'model' => 'Escape',
                'year' => 2021,
                'license_plate' => 'DEF-456',
                'capacity' => 5,
                'color' => 'White',
                'vin' => '3HGBH41JXMN109188',
                'insurance_info' => 'State Farm - Policy #: SF-123456789',
                'registration_expiry' => '2025-08-10',
                'status' => 'active'
            ]
        ];

        foreach ($vehicles as $vehicle) {
            $this->db->insert('vehicles', $vehicle);
        }
        
        echo "Vehicles seeded: " . count($vehicles) . "\n";
    }

    private function seedRides() {
        echo "Seeding rides...\n";
        
        $rides = [
            [
                'customer_id' => 1, // John Doe
                'driver_id' => 2, // Jane Smith
                'vehicle_id' => 1, // Toyota Camry
                'pickup_address' => '123 Main St, Springfield, IL 62701',
                'destination_address' => '456 Oak Ave, Springfield, IL 62702',
                'scheduled_at' => '2024-01-15 10:30:00',
                'started_at' => '2024-01-15 10:35:00',
                'completed_at' => '2024-01-15 11:15:00',
                'actual_distance' => 12.5,
                'estimated_distance' => 11.8,
                'estimated_duration' => 35,
                'actual_duration' => 40,
                'base_fare' => 5.00,
                'distance_fare' => 15.50,
                'time_fare' => 5.00,
                'surge_multiplier' => 1.00,
                'total_fare' => 25.50,
                'driver_earnings' => 20.40,
                'ride_status_id' => 4, // completed
                'special_instructions' => 'Please call when you arrive'
            ],
            [
                'customer_id' => 4, // Alice Johnson
                'driver_id' => 5, // Bob Wilson
                'vehicle_id' => 2, // Honda Civic
                'pickup_address' => '789 Pine St, Springfield, IL 62703',
                'destination_address' => '321 Elm St, Springfield, IL 62704',
                'scheduled_at' => '2024-01-15 14:45:00',
                'started_at' => '2024-01-15 14:47:00',
                'completed_at' => null,
                'actual_distance' => null,
                'estimated_distance' => 8.2,
                'estimated_duration' => 25,
                'actual_duration' => null,
                'base_fare' => 5.00,
                'distance_fare' => 10.75,
                'time_fare' => 0.00,
                'surge_multiplier' => 1.20,
                'total_fare' => 18.90,
                'driver_earnings' => 15.12,
                'ride_status_id' => 3, // in_progress
                'special_instructions' => ''
            ],
            [
                'customer_id' => 1, // John Doe
                'driver_id' => 2, // Jane Smith
                'vehicle_id' => 3, // Ford Escape
                'pickup_address' => 'Springfield Airport',
                'destination_address' => '123 Main St, Springfield, IL 62701',
                'scheduled_at' => '2024-01-10 16:00:00',
                'started_at' => '2024-01-10 16:05:00',
                'completed_at' => '2024-01-10 16:35:00',
                'actual_distance' => 18.3,
                'estimated_distance' => 17.5,
                'estimated_duration' => 30,
                'actual_duration' => 30,
                'base_fare' => 5.00,
                'distance_fare' => 22.88,
                'time_fare' => 5.00,
                'surge_multiplier' => 1.00,
                'total_fare' => 32.88,
                'driver_earnings' => 26.30,
                'ride_status_id' => 4, // completed
                'special_instructions' => 'Pickup at Terminal 1, Door 5'
            ]
        ];

        foreach ($rides as $ride) {
            $this->db->insert('rides', $ride);
        }
        
        echo "Rides seeded: " . count($rides) . "\n";
    }

    private function seedPayments() {
        echo "Seeding payments...\n";
        
        $payments = [
            [
                'ride_id' => 1,
                'amount' => 25.50,
                'payment_method' => 'credit_card',
                'payment_status' => 'completed',
                'transaction_id' => 'txn_' . uniqid(),
                'processed_at' => '2024-01-15 11:16:00'
            ],
            [
                'ride_id' => 2,
                'amount' => 18.90,
                'payment_method' => 'paypal',
                'payment_status' => 'pending',
                'transaction_id' => 'txn_' . uniqid()
            ],
            [
                'ride_id' => 3,
                'amount' => 32.88,
                'payment_method' => 'credit_card',
                'payment_status' => 'completed',
                'transaction_id' => 'txn_' . uniqid(),
                'processed_at' => '2024-01-10 16:36:00'
            ]
        ];

        foreach ($payments as $payment) {
            $this->db->insert('payments', $payment);
        }
        
        echo "Payments seeded: " . count($payments) . "\n";
    }

    private function seedReviews() {
        echo "Seeding reviews...\n";
        
        $reviews = [
            [
                'ride_id' => 1,
                'reviewer_id' => 1, // John Doe (customer reviewing driver)
                'reviewed_id' => 2, // Jane Smith
                'rating' => 5,
                'comment' => 'Great driver! Very professional and friendly. The car was clean and the ride was smooth.',
                'is_public' => 1
            ],
            [
                'ride_id' => 1,
                'reviewer_id' => 2, // Jane Smith (driver reviewing customer)
                'reviewed_id' => 1, // John Doe
                'rating' => 4,
                'comment' => 'Nice passenger, easy to work with. Good communication about pickup location.',
                'is_public' => 1
            ],
            [
                'ride_id' => 3,
                'reviewer_id' => 1, // John Doe (customer reviewing driver)
                'reviewed_id' => 2, // Jane Smith
                'rating' => 5,
                'comment' => 'Excellent service! Driver was on time and helped with luggage. Highly recommended!',
                'is_public' => 1
            ],
            [
                'ride_id' => 3,
                'reviewer_id' => 2, // Jane Smith (driver reviewing customer)
                'reviewed_id' => 1, // John Doe
                'rating' => 5,
                'comment' => 'Great customer! Very polite and understanding about the airport pickup process.',
                'is_public' => 1
            ]
        ];

        foreach ($reviews as $review) {
            $this->db->insert('reviews', $review);
        }
        
        echo "Reviews seeded: " . count($reviews) . "\n";
    }
}

// Run the seeder if called directly
if (php_sapi_name() === 'cli' && basename(__FILE__) === basename($_SERVER['PHP_SELF'])) {
    $seeder = new Seeder();
    $seeder->seedAll();
}