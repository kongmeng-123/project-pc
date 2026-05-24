<?php
echo "=== MAMP MySQL Connection Test ===\n\n";

// Test 1: Empty password
echo "Test 1: root with NO password\n";
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3306;charset=utf8mb4", 'root', '');
    echo "✅ SUCCESS - Connected with empty password!\n";

    // List databases
    $result = $pdo->query("SHOW DATABASES");
    $databases = $result->fetchAll();
    echo "Databases: " . json_encode($databases) . "\n";
} catch (PDOException $e) {
    echo "❌ FAILED: " . $e->getMessage() . "\n";
}

echo "\n---\n\n";

// Test 2: root password
echo "Test 2: root with password 'root'\n";
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3306;charset=utf8mb4", 'root', 'root');
    echo "✅ SUCCESS - Connected with password 'root'!\n";
} catch (PDOException $e) {
    echo "❌ FAILED: " . $e->getMessage() . "\n";
}

echo "\n---\n\n";

// Test 3: root password
echo "Test 3: root with password 'password'\n";
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3306;charset=utf8mb4", 'root', 'password');
    echo "✅ SUCCESS - Connected with password 'password'!\n";
} catch (PDOException $e) {
    echo "❌ FAILED: " . $e->getMessage() . "\n";
}

echo "\n---\n\n";

// Test 4: Try with socket
echo "Test 4: Trying with MAMP socket\n";
try {
    $pdo = new PDO("mysql:unix_socket=/Applications/MAMP/tmp/mysql.sock;charset=utf8mb4", 'root', '');
    echo "✅ SUCCESS - Connected via socket with empty password!\n";
} catch (PDOException $e) {
    echo "❌ FAILED: " . $e->getMessage() . "\n";
}
