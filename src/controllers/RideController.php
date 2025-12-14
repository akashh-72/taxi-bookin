<?php
/**
 * Ride Controller
 */

namespace Controllers;

class RideController extends Controller {
    public function index() {
        // Mock ride data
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
        
        return $this->view('rides/index', [
            'rides' => $rides,
            'title' => 'Rides'
        ]);
    }

    public function show($id) {
        // Mock ride data
        $ride = [
            'id' => $id,
            'customer_name' => 'John Doe',
            'driver_name' => 'Jane Smith',
            'vehicle' => 'Toyota Camry (ABC-123)',
            'pickup_address' => '123 Main St',
            'destination_address' => '456 Oak Ave',
            'scheduled_at' => '2024-01-15 10:30:00',
            'completed_at' => '2024-01-15 11:15:00',
            'total_fare' => 25.50,
            'status' => 'completed',
            'distance' => '12.5 km',
            'duration' => '45 minutes'
        ];
        
        return $this->view('rides/show', [
            'ride' => $ride,
            'title' => 'Ride Details'
        ]);
    }

    public function create() {
        return $this->view('rides/create', [
            'title' => 'Create Ride'
        ]);
    }

    public function store() {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Ride created successfully!');
        redirect('/rides');
    }

    public function edit($id) {
        return $this->view('rides/edit', [
            'ride_id' => $id,
            'title' => 'Edit Ride'
        ]);
    }

    public function update($id) {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Ride updated successfully!');
        redirect('/rides');
    }

    public function delete($id) {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Ride deleted successfully!');
        redirect('/rides');
    }
}