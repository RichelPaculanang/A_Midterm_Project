<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

try {
    $request_uri = $_SERVER['REQUEST_URI'] ?? '/';
    echo "Request URI: $request_uri\n";
    
    // Include and execute the main Symfony handler
    $kernel = require '/Users/riche/midterm-project/public/index.php';
    echo "Kernel loaded successfully\n";
    
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
?>
