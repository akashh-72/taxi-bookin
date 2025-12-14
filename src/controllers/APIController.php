<?php
/**
 * API Controller for AJAX endpoints
 */

namespace Controllers;

class APIController extends Controller {
    public function users() {
        // Mock user data for API
        $users = [
            ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'role' => 'customer'],
            ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com', 'role' => 'driver'],
            ['id' => 3, 'name' => 'Admin User', 'email' => 'admin@example.com', 'role' => 'admin']
        ];
        
        return $this->json([
            'success' => true,
            'data' => $users
        ]);
    }

    public function rides() {
        // Mock ride data for API
        $rides = [
            [
                'id' => 1,
                'customer_name' => 'John Doe',
                'driver_name' => 'Jane Smith',
                'pickup_address' => '123 Main St',
                'destination_address' => '456 Oak Ave',
                'status' => 'completed',
                'fare' => 25.50,
                'scheduled_at' => '2024-01-15 10:30:00'
            ],
            [
                'id' => 2,
                'customer_name' => 'Alice Johnson',
                'driver_name' => 'Bob Wilson',
                'pickup_address' => '789 Pine St',
                'destination_address' => '321 Elm St',
                'status' => 'in_progress',
                'fare' => 15.75,
                'scheduled_at' => '2024-01-15 14:45:00'
            ]
        ];
        
        return $this->json([
            'success' => true,
            'data' => $rides
        ]);
    }

    public function vehicles() {
        // Mock vehicle data for API
        $vehicles = [
            [
                'id' => 1,
                'make' => 'Toyota',
                'model' => 'Camry',
                'year' => 2020,
                'license_plate' => 'ABC-123',
                'capacity' => 4,
                'owner_name' => 'Jane Smith',
                'status' => 'active'
            ],
            [
                'id' => 2,
                'make' => 'Honda',
                'model' => 'Civic',
                'year' => 2019,
                'license_plate' => 'XYZ-789',
                'capacity' => 4,
                'owner_name' => 'Bob Wilson',
                'status' => 'active'
            ]
        ];
        
        return $this->json([
            'success' => true,
            'data' => $vehicles
        ]);
    }
}