<?php
// backend/test_db.php
include 'db_connect.php'; // เรียกใช้ไฟล์เชื่อมต่อที่คุณเขียนไว้

try {
    // ทดลองดึงข้อมูลเวอร์ชันของ MySQL
    $query = $conn->query("SELECT VERSION() as version");
    $row = $query->fetch();
    
    echo "<h1 style='color: green;'>เชื่อมต่อสำเร็จ!</h1>";
    echo "<p>MySQL Version: " . $row['version'] . "</p>";
} catch (PDOException $e) {
    echo "<h1 style='color: red;'>การเชื่อมต่อล้มเหลว:</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>