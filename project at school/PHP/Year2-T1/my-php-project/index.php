<?php
$host = 'db'; // ชื่อเดียวกับ service ใน docker-compose
$user = 'root';
$pass = 'password123';
$db   = 'my_database';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "<h1>Successfully connected to MySQL!</h1>";
?>

