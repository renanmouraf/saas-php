<?php
// Main entry point for the application
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/bootstrap.php';

// Start session
session_start();

// Initialize the application
$app = new \App\App();
$app->run();
