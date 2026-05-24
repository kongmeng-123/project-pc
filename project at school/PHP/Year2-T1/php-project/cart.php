<?php
session_start();
require_once 'config/database.php';

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$products_in_cart = [];
$subtotal = 0;

if (!empty($cart_items)) {
    // Get the IDs from the session keys
    $ids = implode(',', array_keys($cart_items));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products_in_cart = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #EAEDED;
        }

        /* Reusing your Amazon Header */
        header {
            background-color: #131921;
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .logo span {
            color: #febd69;
        }

        main {
            display: flex;
            padding: 20px;
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Left Side: Cart Items */
        .cart-container {
            flex: 3;
            background: white;
            padding: 20px;
        }

        .cart-header {
            border-bottom: 1px solid #DDD;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .cart-item {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #EEE;
            gap: 20px;
        }

        .cart-item img {
            width: 150px;
            height: 150px;
            object-fit: contain;
        }

        .item-details {
            flex: 1;
        }

        .item-price {
            font-weight: bold;
            font-size: 1.2rem;
        }

        /* Right Side: Subtotal Box */
        .checkout-box {
            flex: 1;
            background: white;
            padding: 20px;
            height: fit-content;
        }

        .btn-checkout {
            background-color: #ffd814;
            border: 1px solid #fcd200;
            border-radius: 8px;
            padding: 10px;
            width: 100%;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <header>
        <div class="logo" onclick="window.location.href='index.php'" style="cursor:pointer">Easy<span>shop</span></div>
        <div style="color: white;"><i class="fas fa-shopping-cart"></i> Cart</div>
    </header>

    <main>
        <div class="cart-container">
            <div class="cart-header">
                <h1>Shopping Cart</h1>
                <p style="text-align: right;">Price</p>
            </div>

            <?php if (empty($products_in_cart)): ?>
                <p>Your Easy Shop Cart is empty. <a href="index.php">Continue shopping.</a></p>
            <?php else: ?>
                <?php foreach ($products_in_cart as $product):
                    $qty = $cart_items[$product['id']];
                    $item_total = $product['price'] * $qty;
                    $subtotal += $item_total;
                ?>
                    <div class="cart-item">
                        <img src="images/<?php echo $product['image']; ?>" onerror="this.src='https://placehold.co/150'">
                        <div class="item-details">
                            <h3><?php echo $product['name']; ?></h3>
                            <p style="color: #007185;">In Stock</p>
                            <p>Quantity: <?php echo $qty; ?></p>
                        </div>
                        <div class="item-price">$<?php echo number_format($product['price'], 2); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="checkout-box">
            <h3>Subtotal (<?php echo array_sum($cart_items); ?> items): <strong>$<?php echo number_format($subtotal, 2); ?></strong></h3>
            <button class="btn-checkout" onclick="window.location.href='checkout.php'">Proceed to Checkout</button>
        </div>
    </main>

</body>

</html>