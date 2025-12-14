<?php
/**
 * Middleware for Authentication and Authorization
 */

class Middleware {
    /**
     * Check if user is authenticated
     */
    public static function auth() {
        if (!isset($_SESSION['user_id'])) {
            if (self::isAjax()) {
                http_response_code(401);
                echo json_encode(['error' => 'Authentication required']);
                exit;
            } else {
                redirect('/login');
            }
        }
    }

    /**
     * Check if user has specific role
     */
    public static function role($required_role) {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $required_role) {
            if (self::isAjax()) {
                http_response_code(403);
                echo json_encode(['error' => 'Insufficient permissions']);
                exit;
            } else {
                http_response_code(403);
                echo "Access denied. Required role: {$required_role}";
                exit;
            }
        }
    }

    /**
     * Check if user has any of the specified roles
     */
    public static function roles($roles) {
        if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], $roles)) {
            if (self::isAjax()) {
                http_response_code(403);
                echo json_encode(['error' => 'Insufficient permissions']);
                exit;
            } else {
                http_response_code(403);
                echo "Access denied. Required roles: " . implode(', ', $roles);
                exit;
            }
        }
    }

    /**
     * Check CSRF token for POST requests
     */
    public static function csrf() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify($_POST['csrf_token'] ?? '')) {
                if (self::isAjax()) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Invalid CSRF token']);
                    exit;
                } else {
                    http_response_code(400);
                    echo "Invalid CSRF token";
                    exit;
                }
            }
        }
    }

    /**
     * Rate limiting for API endpoints
     */
    public static function rateLimit($max_requests = 60, $time_window = 60) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $key = 'rate_limit_' . md5($ip);
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'count' => 1,
                'reset_time' => time() + $time_window
            ];
            return;
        }
        
        $data = $_SESSION[$key];
        
        if (time() > $data['reset_time']) {
            $_SESSION[$key] = [
                'count' => 1,
                'reset_time' => time() + $time_window
            ];
            return;
        }
        
        if ($data['count'] >= $max_requests) {
            if (self::isAjax()) {
                http_response_code(429);
                echo json_encode(['error' => 'Rate limit exceeded']);
                exit;
            } else {
                http_response_code(429);
                echo "Too many requests. Please try again later.";
                exit;
            }
        }
        
        $_SESSION[$key]['count']++;
    }

    /**
     * Check if request is AJAX
     */
    private static function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Validate input data
     */
    public static function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? null;
            $rule_parts = explode('|', $rule);
            
            foreach ($rule_parts as $part) {
                $param = null;
                if (strpos($part, ':') !== false) {
                    list($rule_name, $param) = explode(':', $part);
                } else {
                    $rule_name = $part;
                }
                
                switch ($rule_name) {
                    case 'required':
                        if (empty($value)) {
                            $errors[$field][] = "{$field} is required";
                        }
                        break;
                        
                    case 'email':
                        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field][] = "{$field} must be a valid email";
                        }
                        break;
                        
                    case 'min':
                        if (!empty($value) && strlen($value) < $param) {
                            $errors[$field][] = "{$field} must be at least {$param} characters";
                        }
                        break;
                        
                    case 'max':
                        if (!empty($value) && strlen($value) > $param) {
                            $errors[$field][] = "{$field} must not exceed {$param} characters";
                        }
                        break;
                        
                    case 'numeric':
                        if (!empty($value) && !is_numeric($value)) {
                            $errors[$field][] = "{$field} must be numeric";
                        }
                        break;
                        
                    case 'in':
                        $allowed = explode(',', $param);
                        if (!empty($value) && !in_array($value, $allowed)) {
                            $errors[$field][] = "{$field} must be one of: " . implode(', ', $allowed);
                        }
                        break;
                }
            }
        }
        
        return $errors;
    }
}

// Helper functions for middleware
function auth() {
    Middleware::auth();
}

function role($required_role) {
    Middleware::role($required_role);
}

function roles($roles) {
    Middleware::roles($roles);
}

function csrf() {
    Middleware::csrf();
}

function rateLimit($max = 60, $window = 60) {
    Middleware::rateLimit($max, $window);
}