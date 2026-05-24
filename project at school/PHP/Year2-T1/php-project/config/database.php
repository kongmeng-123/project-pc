<?php
// MAMP default settings
$db_name = 'lumiya_shop';
$username = 'root';
$password = 'root'; // MAMP default password
$host = 'localhost';
$port = '8889'; // MAMP default MySQL port

try {
    // Try socket connection first (MAMP default)
    try {
        $pdo = new PDO("mysql:unix_socket=/Applications/MAMP/tmp/mysql/mysql.sock;dbname=$db_name;charset=utf8mb4", $username, $password);
    } catch (PDOException $e) {
        // Fallback to TCP/IP connection if socket fails
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db_name;charset=utf8mb4", $username, $password);
    }

    // Set error mode to exception to handle errors easily
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    // If both connection methods fail, show detailed error
    die("Database Connection Error: " . $e->getMessage() . "<br><br>Please check:<br>1. MAMP is running<br>2. Database 'lumiya_shop' exists<br>3. MySQL port is 8889 (MAMP default)");
}

// Show success message only when this file is accessed directly (not included)
if (basename($_SERVER['PHP_SELF']) === 'database.php') {
    echo "<div style='font-family: Arial, sans-serif; padding: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; max-width: 500px; margin: 50px auto;'>";
    echo "<h2 style='margin: 0 0 10px 0;'>✅ Database Connected Successfully!</h2>";
    echo "<p style='margin: 0;'>Connected to database: <strong>$db_name</strong></p>";
    echo "</div>";
}
