<?php
session_start();

// Check if a product ID was sent
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // If the cart doesn't exist yet, create it
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // If product is already in cart, increase quantity, otherwise add it
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }

    // Redirect back to the homepage
    header("Location: index.php");
    exit();
}
?>