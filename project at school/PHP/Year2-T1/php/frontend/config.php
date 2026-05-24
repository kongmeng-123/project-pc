<?php
// Database Configuration
define('DB_HOST', 'db');
define('DB_USER', 'root');
define('DB_PASS', 'password123');
define('DB_NAME', 'my_database');

// Create database connection
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
