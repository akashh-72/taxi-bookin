<?php
/**
 * Vehicle Controller
 */

namespace Controllers;

class VehicleController extends Controller {
    public function index() {
        // Mock vehicle data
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
        
        return $this->view('vehicles/index', [
            'vehicles' => $vehicles,
            'title' => 'Vehicles'
        ]);
    }

    public function show($id) {
        // Mock vehicle data
        $vehicle = [
            'id' => $id,
            'make' => 'Toyota',
            'model' => 'Camry',
            'year' => 2020,
            'license_plate' => 'ABC-123',
            'capacity' => 4,
            'owner_name' => 'Jane Smith',
            'owner_email' => 'jane@example.com',
            'status' => 'active',
            'created_at' => '2024-01-01 10:00:00'
        ];
        
        return $this->view('vehicles/show', [
            'vehicle' => $vehicle,
            'title' => 'Vehicle Details'
        ]);
    }

    public function create() {
        return $this->view('vehicles/create', [
            'title' => 'Create Vehicle'
        ]);
    }

    public function store() {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Vehicle created successfully!');
        redirect('/vehicles');
    }

    public function edit($id) {
        return $this->view('vehicles/edit', [
            'vehicle_id' => $id,
            'title' => 'Edit Vehicle'
        ]);
    }

    public function update($id) {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Vehicle updated successfully!');
        redirect('/vehicles');
    }

    public function delete($id) {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Vehicle deleted successfully!');
        redirect('/vehicles');
    }
}