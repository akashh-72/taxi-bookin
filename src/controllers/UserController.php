<?php
/**
 * User Controller
 */

namespace Controllers;

class UserController extends Controller {
    public function index() {
        // This would typically fetch users from database
        $users = [
            ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'role' => 'customer'],
            ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com', 'role' => 'driver'],
            ['id' => 3, 'name' => 'Admin User', 'email' => 'admin@example.com', 'role' => 'admin']
        ];
        
        return $this->view('users/index', [
            'users' => $users,
            'title' => 'Users'
        ]);
    }

    public function show($id) {
        // Mock user data
        $user = [
            'id' => $id,
            'name' => 'User ' . $id,
            'email' => 'user' . $id . '@example.com',
            'role' => 'customer',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->view('users/show', [
            'user' => $user,
            'title' => 'User Details'
        ]);
    }

    public function create() {
        return $this->view('users/create', [
            'title' => 'Create User'
        ]);
    }

    public function store() {
        // Validate CSRF token
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        // In a real app, you would save to database
        $data = [
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'role' => $_POST['role'] ?? 'customer'
        ];
        
        flash('success', 'User created successfully!');
        redirect('/users');
    }

    public function edit($id) {
        // Mock user data for editing
        $user = [
            'id' => $id,
            'name' => 'User ' . $id,
            'email' => 'user' . $id . '@example.com',
            'role' => 'customer'
        ];
        
        return $this->view('users/edit', [
            'user' => $user,
            'title' => 'Edit User'
        ]);
    }

    public function update($id) {
        // Validate CSRF token
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'User updated successfully!');
        redirect('/users');
    }

    public function delete($id) {
        // Validate CSRF token
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'User deleted successfully!');
        redirect('/users');
    }
}