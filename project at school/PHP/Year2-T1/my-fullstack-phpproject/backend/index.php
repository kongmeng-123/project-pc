<?php
// อนุญาตให้ Frontend เรียกใช้ข้อมูลได้ (CORS)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$host = 'db';
$db   = 'my_database';
$user = 'user';
$pass = 'password';

$response = ["status" => "error", "message" => "Something went wrong"];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    // ถ้าต่อ Database ติด ให้ส่งข้อความสำเร็จ
    $response = [
        "status" => "success",
        "message" => "connected succeefully .",
        "php_version" => phpversion()
    ];
} catch (PDOException $e) {
    $response["message"] = "Database Connection Failed: " . $e->getMessage();
}

// ส่งค่ากลับไปให้ Frontend
echo json_encode($response);
?>