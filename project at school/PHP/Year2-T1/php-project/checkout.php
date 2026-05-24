<?php
session_start();
require_once 'config/database.php';
require_once 'classes/Order.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$cart_items = $_SESSION['cart'];
$subtotal = 0;

// Get product details for summary
$ids = implode(',', array_keys($cart_items));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cart_with_data = [];
foreach ($products as $p) {
    $qty = $cart_items[$p['id']];
    $p['quantity'] = $qty;
    $p['product_id'] = $p['id']; // Map id to product_id for Order class
    $cart_with_data[] = $p;
    $subtotal += $p['price'] * $qty;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderObj = new Order($pdo);
    $shippingInfo = [
        'full_name' => $_POST['full_name'],
        'address' => $_POST['address'],
        'city' => $_POST['city'],
        'zip' => $_POST['zip']
    ];

    $orderId = $orderObj->createOrder($_SESSION['user_id'], $cart_with_data, $shippingInfo);

    if ($orderId) {
        $_SESSION['cart'] = []; // Clear cart
        header("Location: order_success.php?id=$orderId");
        exit();
    } else {
        $error = "Failed to place order. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Easy Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; background: #EAEDED; margin: 0; padding: 0; }
        header { background: #131921; color: white; padding: 15px 20px; text-align: center; }
        .logo { font-size: 1.5rem; font-weight: bold; cursor: pointer; }
        .logo span { color: #febd69; }
        main { display: flex; max-width: 1000px; margin: 20px auto; gap: 20px; padding: 0 20px; }
        .checkout-form { flex: 2; background: white; padding: 25px; border-radius: 4px; }
        .order-summary { flex: 1; background: white; padding: 20px; border-radius: 4px; height: fit-content; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #DDD; border-radius: 4px; }
        .btn-place { background: #ffd814; border: 1px solid #fcd200; border-radius: 8px; padding: 15px; width: 100%; cursor: pointer; font-weight: bold; font-size: 1rem; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #EEE; padding-bottom: 10px; }
    </style>
</head>
<body>
    <header>
        <div class="logo" onclick="window.location.href='index.php'">Easy<span>shop</span></div>
    </header>

    <main>
        <div class="checkout-form">
            <h2>Shipping Address</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" required></textarea>
                </div>
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" required>
                </div>
                <div class="form-group">
                    <label>ZIP Code</label>
                    <input type="text" name="zip" required>
                </div>
                
                <h2>Payment Method</h2>
                <p><i class="fas fa-credit-card"></i> Payment on Delivery (Cash)</p>
                
                <button type="submit" class="btn-place">Place Your Order</button>
            </form>
        </div>

        <div class="order-summary">
            <h3>Order Summary</h3>
            <?php foreach ($cart_with_data as $item): ?>
                <div class="summary-item">
                    <span><?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)</span>
                    <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
            <?php endforeach; ?>
            <div class="summary-item" style="font-weight: bold; font-size: 1.2rem; border: none; margin-top: 15px;">
                <span>Order Total:</span>
                <span>$<?php echo number_format($subtotal, 2); ?></span>
            </div>
        </div>
    </main>
</body>
</html>
