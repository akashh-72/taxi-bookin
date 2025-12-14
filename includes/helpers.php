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

// Authentication helpers
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function get_current_user_role() {
    return $_SESSION['user_role'] ?? null;
}

function get_current_user_name() {
    return $_SESSION['user_name'] ?? null;
}

// User permissions
function can_access_admin() {
    return get_current_user_role() === 'admin';
}

function can_access_driver() {
    return in_array(get_current_user_role(), ['admin', 'driver']);
}

function can_manage_users() {
    return get_current_user_role() === 'admin';
}

function can_manage_rides() {
    return in_array(get_current_user_role(), ['admin', 'driver']);
}

function can_view_payments() {
    return get_current_user_role() === 'admin';
}

function can_view_reviews() {
    return in_array(get_current_user_role(), ['admin', 'driver']);
}

// Date and time helpers
function format_datetime($datetime, $format = 'M j, g:i A') {
    if (empty($datetime)) return 'N/A';
    return date($format, strtotime($datetime));
}

function format_date($date, $format = 'M j, Y') {
    if (empty($date)) return 'N/A';
    return date($format, strtotime($date));
}

function time_ago($datetime) {
    if (empty($datetime)) return 'N/A';
    
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . ' minutes ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    if ($time < 2592000) return floor($time/86400) . ' days ago';
    
    return format_datetime($datetime);
}

// Number formatting helpers
function format_currency($amount, $currency = '$') {
    return $currency . number_format($amount, 2);
}

function format_distance($distance, $unit = 'km') {
    return number_format($distance, 1) . ' ' . $unit;
}

function format_duration($minutes) {
    if ($minutes < 60) {
        return $minutes . ' min';
    }
    $hours = floor($minutes / 60);
    $remaining_minutes = $minutes % 60;
    return $hours . 'h ' . $remaining_minutes . 'm';
}

// Status helpers
function get_status_class($status) {
    $status_classes = [
        'pending' => 'warning',
        'confirmed' => 'info',
        'in_progress' => 'success',
        'completed' => 'success',
        'cancelled' => 'danger',
        'failed' => 'danger'
    ];
    
    return $status_classes[$status] ?? 'secondary';
}

function get_status_icon($status) {
    $status_icons = [
        'pending' => 'fas fa-clock',
        'confirmed' => 'fas fa-check',
        'in_progress' => 'fas fa-play',
        'completed' => 'fas fa-check-circle',
        'cancelled' => 'fas fa-times-circle',
        'failed' => 'fas fa-exclamation-triangle'
    ];
    
    return $status_icons[$status] ?? 'fas fa-question';
}

// Array helpers
function array_pluck($array, $key) {
    return array_map(function($item) use ($key) {
        return is_array($item) ? ($item[$key] ?? null) : $item->$key;
    }, $array);
}

function array_group_by($array, $key) {
    $result = [];
    foreach ($array as $item) {
        $value = is_array($item) ? ($item[$key] ?? null) : $item->$key;
        $result[$value][] = $item;
    }
    return $result;
}

// Validation helpers
function validate_required($value) {
    return !empty(trim($value));
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_phone($phone) {
    return preg_match('/^[\+]?[1-9][\d]{0,15}$/', preg_replace('/[\s\-\(\)]/', '', $phone));
}

function validate_numeric($value, $min = null, $max = null) {
    if (!is_numeric($value)) return false;
    
    if ($min !== null && $value < $min) return false;
    if ($max !== null && $value > $max) return false;
    
    return true;
}

// URL helpers
function generate_pagination_url($baseUrl, $page, $params = []) {
    $params['page'] = $page;
    return $baseUrl . '?' . http_build_query($params);
}

function build_query_string($params) {
    return http_build_query(array_filter($params, function($value) {
        return $value !== '' && $value !== null;
    }));
}

// Logging helpers
function log_activity($action, $details = []) {
    if (is_logged_in()) {
        error_log(sprintf(
            '[USER:%d] %s: %s',
            get_current_user_id(),
            $action,
            json_encode($details)
        ));
    }
}

function log_error($message, $context = []) {
    error_log(sprintf('ERROR: %s | Context: %s', $message, json_encode($context)));
}

// Security helpers
function generate_token($length = 32) {
    return bin2hex(random_bytes($length));
}

function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

function sanitize_filename($filename) {
    return preg_replace('/[^a-zA-Z0-9\.\-_]/', '_', $filename);
}

// Response helpers
function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function error_response($message, $status = 400, $details = []) {
    json_response([
        'error' => $message,
        'details' => $details
    ], $status);
}

function success_response($message, $data = []) {
    json_response([
        'success' => true,
        'message' => $message,
        'data' => $data
    ]);
}