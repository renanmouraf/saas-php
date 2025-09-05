<?php
// Bootstrap file to initialize the application

// Error reporting based on environment
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Set timezone
date_default_timezone_set('UTC');

// Load additional configuration if needed
// require_once BASE_PATH . '/config/database.php';
// require_once BASE_PATH . '/config/routes.php';

// Include database class
require_once BASE_PATH . '/database/init.php';

// Autoload classes if not using Composer
// spl_autoload_register(function ($class) {
//     $file = BASE_PATH . '/src/' . str_replace('\\', '/', $class) . '.php';
//     if (file_exists($file)) {
//         require_once $file;
//     }
// });
