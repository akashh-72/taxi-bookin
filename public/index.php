<?php
/**
 * Main Application Entry Point
 */

// Start session
session_start();

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load environment configuration
require_once __DIR__ . '/../includes/config.php';

// Load autoloader or manual includes
require_once __DIR__ . '/../includes/autoloader.php';

// Initialize the application
$app = new App();

// Handle the request
$app->handleRequest();