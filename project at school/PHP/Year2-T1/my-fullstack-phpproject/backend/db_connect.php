<?php
// backend/db_connect.php

$host = "db"; // In Docker, use the service name 'db' from docker-compose.yml
$user = "root";
$pass = "your_password"; // Match this with your docker-compose.yml environment
$dbname = "kidsgoals_db";

try {
    // Using PDO for better security
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Un-comment the line below for testing
    // echo "Connected successfully"; 
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>