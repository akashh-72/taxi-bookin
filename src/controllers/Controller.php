<?php
/**
 * Base Controller Class
 */

namespace Controllers;

use Views\View;

abstract class Controller {
    protected function view($template, $data = []) {
        return View::make($template, $data);
    }

    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? null;
            $ruleParts = explode('|', $rule);
            
            foreach ($ruleParts as $rulePart) {
                if ($rulePart === 'required' && empty($value)) {
                    $errors[$field][] = "{$field} is required";
                }
                
                if ($rulePart === 'email' && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = "{$field} must be a valid email";
                }
                
                if (preg_match('/^min:(\d+)$/', $rulePart, $matches)) {
                    $min = (int) $matches[1];
                    if (!empty($value) && strlen($value) < $min) {
                        $errors[$field][] = "{$field} must be at least {$min} characters";
                    }
                }
                
                if (preg_match('/^max:(\d+)$/', $rulePart, $matches)) {
                    $max = (int) $matches[1];
                    if (!empty($value) && strlen($value) > $max) {
                        $errors[$field][] = "{$field} must not exceed {$max} characters";
                    }
                }
            }
        }
        
        return $errors;
    }
}