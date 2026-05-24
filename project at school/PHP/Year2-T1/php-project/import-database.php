<?php
// Import database schema
$db_name = 'lumiya_shop';
$username = 'root';
$password = 'root';
$host = 'localhost';
$port = '8889';

try {
    // Connect without database first
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read SQL file
    $sql = file_get_contents(__DIR__ . '/database.sql');
    
    // Execute SQL statements
    $pdo->exec($sql);
    
    echo "✅ Database imported successfully!<br>";
    echo "Database: lumiya_shop<br>";
    echo "Tables created: admin_users, users, categories, products, orders, order_items, activity_logs, reviews<br>";
    echo "Sample data inserted: 1 admin user, 5 categories, 5 products<br><br>";
    echo "<strong>Admin Login:</strong><br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br><br>";
    echo "<a href='index.php'>Go to Shop</a> | <a href='admin/login.php'>Go to Admin</a>";
    
} catch (PDOException $e) {
    die("❌ Database import failed: " . $e->getMessage());
}
