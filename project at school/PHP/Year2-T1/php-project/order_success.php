<?php
session_start();
require_once 'config/database.php';

$orderId = $_GET['id'] ?? null;

if (!$orderId) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Success - Easy Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; background: #EAEDED; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .success-box { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; max-width: 500px; }
        .icon { color: #1a8917; font-size: 4rem; margin-bottom: 20px; }
        h1 { color: #2c3e50; }
        .order-id { font-size: 1.2rem; color: #007185; margin: 15px 0; }
        .btn-home { display: inline-block; background: #ffd814; border: 1px solid #fcd200; border-radius: 8px; padding: 12px 25px; cursor: pointer; font-weight: bold; text-decoration: none; color: black; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="success-box">
        <div class="icon"><i class="fas fa-check-circle"></i></div>
        <h1>Order Placed!</h1>
        <p>Thank you for shopping with Easy Shop. Your order has been placed successfully.</p>
        <div class="order-id">Order ID: #<?php echo htmlspecialchars($orderId); ?></div>
        <p>A confirmation email has been sent to your registered address.</p>
        <a href="index.php" class="btn-home">Continue Shopping</a>
    </div>
</body>
</html>
