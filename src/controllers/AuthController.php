<?php
/**
 * Authentication Controller
 */

namespace Controllers;

class AuthController extends Controller {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->handleLogin();
        }
        
        return $this->view('auth/login', [
            'title' => 'Login'
        ]);
    }
    
    public function logout() {
        session_destroy();
        redirect('/login');
    }
    
    private function handleLogin() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $this->setError('Email and password are required');
            return $this->view('auth/login', ['title' => 'Login']);
        }
        
        try {
            // For demo purposes, create mock users
            $users = $this->getMockUsers();
            $user = null;
            
            foreach ($users as $u) {
                if ($u['email'] === $email && $u['password'] === $password) {
                    $user = $u;
                    break;
                }
            }
            
            if ($user) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['name'];
                
                // Redirect based on role
                switch ($user['role']) {
                    case 'admin':
                        redirect('/admin');
                        break;
                    case 'driver':
                        redirect('/driver/dashboard');
                        break;
                    default:
                        redirect('/');
                }
            } else {
                $this->setError('Invalid email or password');
                return $this->view('auth/login', ['title' => 'Login']);
            }
            
        } catch (\Exception $e) {
            error_log("Login error: " . $e->getMessage());
            $this->setError('An error occurred. Please try again.');
            return $this->view('auth/login', ['title' => 'Login']);
        }
    }
    
    private function getMockUsers() {
        return [
            [
                'id' => 1,
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => 'admin123',
                'role' => 'admin'
            ],
            [
                'id' => 2,
                'name' => 'John Driver',
                'email' => 'driver@example.com',
                'password' => 'driver123',
                'role' => 'driver'
            ],
            [
                'id' => 3,
                'name' => 'Jane Customer',
                'email' => 'customer@example.com',
                'password' => 'customer123',
                'role' => 'customer'
            ]
        ];
    }
    
    private function setError($message) {
        $_SESSION['error'] = $message;
    }
}