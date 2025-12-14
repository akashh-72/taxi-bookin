<?php
/**
 * Utility Functions
 */

// HTML escape function
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// URL helper
function url($path = '') {
    return config('app.url', 'http://localhost') . '/' . ltrim($path, '/');
}

// Asset URL helper
function asset($path) {
    return config('app.url', 'http://localhost') . '/assets/' . ltrim($path, '/');
}

// Redirect helper
function redirect($url) {
    header("Location: {$url}");
    exit;
}

// Flash messages
function flash($key, $message = null) {
    if ($message === null) {
        if (isset($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $message;
        }
        return null;
    } else {
        $_SESSION['flash'][$key] = $message;
    }
}

// CSRF token
function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function csrf_verify($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Old input data
function old($key, $default = '') {
    return $_SESSION['old'][$key] ?? $default;
}

// Set old input data
function set_old($data) {
    $_SESSION['old'] = $data;
}

// Clear old input data
function clear_old() {
    unset($_SESSION['old']);
}