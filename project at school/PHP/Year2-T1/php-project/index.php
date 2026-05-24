<?php
session_start();

// 1. Include config and class files
require_once 'config/database.php';
require_once 'classes/Product.php';

// 2. Instantiate Product object and fetch products
$productObj = new Product($pdo);
$products = $productObj->getAllProducts();

// 3. Function to get placeholder image based on product category
function getProductPlaceholder($productName)
{
    $name = strtolower($productName);

    // Electronics
    if (strpos($name, 'laptop') !== false || strpos($name, 'computer') !== false) {
        return 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'phone') !== false || strpos($name, 'mobile') !== false) {
        return 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'headphone') !== false || strpos($name, 'earphone') !== false || strpos($name, 'airpods') !== false) {
        return 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'watch') !== false || strpos($name, 'smartwatch') !== false) {
        return 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'camera') !== false) {
        return 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'tablet') !== false || strpos($name, 'ipad') !== false) {
        return 'https://images.unsplash.com/photo-1561154464-82e9adf32764?w=400&h=400&fit=crop';
    }

    // Fashion & Accessories
    if (strpos($name, 'shoe') !== false || strpos($name, 'sneaker') !== false) {
        return 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'bag') !== false || strpos($name, 'backpack') !== false) {
        return 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'shirt') !== false || strpos($name, 't-shirt') !== false) {
        return 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'jacket') !== false || strpos($name, 'coat') !== false) {
        return 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&h=400&fit=crop';
    }

    // Home & Kitchen
    if (strpos($name, 'coffee') !== false || strpos($name, 'mug') !== false) {
        return 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'lamp') !== false || strpos($name, 'light') !== false) {
        return 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400&h=400&fit=crop';
    }
    if (strpos($name, 'chair') !== false) {
        return 'https://images.unsplash.com/photo-1503602642458-232111445657?w=400&h=400&fit=crop';
    }

    // Books & Media
    if (strpos($name, 'book') !== false) {
        return 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400&h=400&fit=crop';
    }

    // Sports & Fitness
    if (strpos($name, 'ball') !== false || strpos($name, 'sport') !== false) {
        return 'https://images.unsplash.com/photo-1519861531473-9200262188bf?w=400&h=400&fit=crop';
    }

    // Beauty & Personal Care
    if (strpos($name, 'perfume') !== false || strpos($name, 'fragrance') !== false) {
        return 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=400&h=400&fit=crop';
    }

    // Default
    return 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easy Shop Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- RESET & BASIC --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #EAEDED;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* --- HEADER (Amazon Dark Blue) --- */
        header {
            background-color: #131921;
            color: white;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            margin-right: 10px;
            cursor: pointer;
        }

        .logo span {
            color: #febd69;
        }

        /* Search Bar */
        .search-container {
            flex-grow: 1;
            display: flex;
            border-radius: 4px;
            overflow: hidden;
            max-width: 800px;
        }

        .search-container input {
            width: 100%;
            padding: 10px 15px;
            border: none;
            outline: none;
            font-size: 0.95rem;
        }

        .search-container button {
            background-color: #febd69;
            border: none;
            padding: 0 20px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .search-container button:hover {
            background-color: #f3a847;
        }

        .search-container button i {
            font-size: 1.2rem;
            color: #131921;
        }

        /* Nav Icons */
        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
            font-size: 0.9rem;
        }

        .nav-item {
            cursor: pointer;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 5px 10px;
            border-radius: 2px;
            transition: border 0.2s;
        }

        .nav-item:hover {
            border: 1px solid white;
        }

        .nav-item span:first-child {
            font-size: 0.75rem;
            color: #ccc;
        }

        .nav-item span:last-child {
            font-weight: bold;
        }

        .cart-icon {
            display: flex;
            align-items: center;
            font-weight: bold;
            position: relative;
        }

        .cart-icon i {
            font-size: 2rem;
            margin-right: 5px;
        }

        .cart-count {
            position: absolute;
            top: -5px;
            left: 15px;
            background-color: #f08804;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
        }

        /* --- MAIN BODY --- */
        main {
            flex: 1;
            padding: 20px;
            max-width: 1500px;
            margin: 0 auto;
            width: 100%;
        }

        /* Banner */
        .banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            margin-bottom: 30px;
            text-align: center;
            border-radius: 8px;
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .banner h2 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .banner p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }

        /* --- ENHANCED PRODUCT CARD --- */
        .product-card {
            background: white;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            border-radius: 8px;
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        /* Badge for new/featured products */
        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #ff4757;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: bold;
            z-index: 2;
        }

        .product-image-container {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }

        .product-image-container img {
            max-height: 100%;
            max-width: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .product-card:hover .product-image-container img {
            transform: scale(1.05);
        }

        /* Shimmer effect for loading images */
        .product-image-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            100% {
                left: 100%;
            }
        }

        .product-title {
            font-size: 1rem;
            line-height: 1.4;
            max-height: 2.8em;
            overflow: hidden;
            margin-bottom: 8px;
            color: #0F1111;
            font-weight: 500;
        }

        .product-title:hover {
            color: #c7511f;
            cursor: pointer;
        }

        /* Amazon-style Price */
        .product-price {
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: #0F1111;
            font-weight: 600;
        }

        .product-price small {
            font-size: 0.8rem;
            vertical-align: top;
        }

        .currency {
            font-size: 0.85rem;
            vertical-align: top;
        }

        .original-price {
            font-size: 0.9rem;
            color: #565959;
            text-decoration: line-through;
            margin-left: 8px;
        }

        /* Rating Stars */
        .rating {
            color: #ffa41c;
            font-size: 0.9rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .rating-count {
            color: #007185;
            font-size: 0.85rem;
            cursor: pointer;
        }

        .rating-count:hover {
            color: #c7511f;
            text-decoration: underline;
        }

        /* Prime Badge */
        .prime-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #00a8e1;
            font-size: 0.85rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .prime-badge i {
            font-size: 1rem;
        }

        /* Add to Cart Button */
        .btn-add {
            background-color: #ffd814;
            border: 1px solid #fcd200;
            border-radius: 20px;
            padding: 10px;
            width: 100%;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 500;
            box-shadow: 0 2px 5px rgba(213, 217, 217, .5);
            transition: all 0.2s;
        }

        .btn-add:hover {
            background-color: #f7ca00;
            border-color: #f2c200;
            box-shadow: 0 3px 8px rgba(213, 217, 217, .7);
        }

        .btn-add:active {
            transform: scale(0.98);
        }

        /* Stock indicator */
        .stock-info {
            font-size: 0.85rem;
            color: #007600;
            margin-bottom: 8px;
            font-weight: 500;
        }

        /* --- FOOTER --- */
        footer {
            background-color: #232F3E;
            color: #DDD;
            text-align: center;
            padding: 30px;
            margin-top: 40px;
            font-size: 0.9rem;
        }

        .footer-links a {
            color: #DDD;
            margin: 0 10px;
            text-decoration: underline;
        }

        .footer-links a:hover {
            color: white;
        }

        /* Loading State */
        .loading {
            text-align: center;
            padding: 50px;
            font-size: 1.2rem;
            color: #666;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header {
                flex-wrap: wrap;
                gap: 10px;
            }

            .search-container {
                order: 3;
                width: 100%;
            }

            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                gap: 15px;
            }

            .banner {
                padding: 20px;
            }

            .banner h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo" onclick="window.location.href='index.php'" style="cursor:pointer">Easy<span>shop</span></div>

        <div class="search-container">
            <input type="text" placeholder="Search Easy Shop" id="searchInput">
            <button onclick="performSearch()"><i class="fas fa-search"></i></button>
        </div>

        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="nav-item">
                    <span>Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="logout.php" style="color: #febd69; font-weight: bold;">Sign Out</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="nav-item">
                    <span>Hello, Sign in</span>
                    <span>Account & Lists</span>
                </a>
            <?php endif; ?>
            <a href="cart.php" class="nav-item cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount"><?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?></span>
                <span>Cart</span>
            </a>
        </div>
    </header>

    <main>
        <div class="banner">
            <h2>🎉 Welcome to Easy Shop Store!</h2>
            <p>Fast delivery on millions of items • Prime members get FREE shipping</p>
        </div>

        <div class="product-grid" id="productGrid">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $index => $product): ?>
                    <?php
                    // Get image path or use smart placeholder
                    $imagePath = !empty($product['image']) && file_exists('images/' . $product['image'])
                        ? 'images/' . htmlspecialchars($product['image'])
                        : getProductPlaceholder($product['name']);

                    // Generate random rating between 3.5 and 5.0
                    $rating = rand(35, 50) / 10;
                    $fullStars = floor($rating);
                    $hasHalfStar = ($rating - $fullStars) >= 0.5;

                    // Generate random review count
                    $reviewCount = rand(100, 9999);

                    // Random discount
                    $hasDiscount = $index % 3 == 0;
                    $originalPrice = $hasDiscount ? $product['price'] * 1.2 : null;
                    ?>
                    <div class="product-card" data-product-id="<?php echo $product['id']; ?>">
                        <?php if ($index < 3): ?>
                            <div class="product-badge">Featured</div>
                        <?php endif; ?>

                        <div class="product-image-container">
                            <img src="<?php echo $imagePath; ?>"
                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                                loading="lazy"
                                onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop'">
                        </div>

                        <div class="product-info">
                            <div class="product-title"><?php echo htmlspecialchars($product['name']); ?></div>

                            <div class="rating">
                                <?php for ($i = 0; $i < $fullStars; $i++): ?>
                                    <i class="fas fa-star"></i>
                                <?php endfor; ?>
                                <?php if ($hasHalfStar): ?>
                                    <i class="fas fa-star-half-alt"></i>
                                <?php endif; ?>
                                <?php for ($i = 0; $i < (5 - $fullStars - ($hasHalfStar ? 1 : 0)); $i++): ?>
                                    <i class="far fa-star"></i>
                                <?php endfor; ?>
                                <span class="rating-count"><?php echo number_format($reviewCount); ?></span>
                            </div>

                            <?php if ($index % 4 == 0): ?>
                                <div class="prime-badge">
                                    <i class="fas fa-bolt"></i> Prime
                                </div>
                            <?php endif; ?>

                            <div class="product-price">
                                <span class="currency">$</span><?php echo floor($product['price']); ?><small><?php echo substr(number_format($product['price'], 2), -3); ?></small>
                                <?php if ($hasDiscount): ?>
                                    <span class="original-price">$<?php echo number_format($originalPrice, 2); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="stock-info">
                                <?php echo ($index % 5 == 0) ? '⚡ Only 3 left in stock' : '✓ In Stock'; ?>
                            </div>

                            <button class="btn-add" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>')">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="loading">
                    <i class="fas fa-box-open" style="font-size: 3rem; color: #ccc; margin-bottom: 20px;"></i>
                    <p>No products found. Please add products to your database.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="footer-links">
            <a href="#">Conditions of Use</a>
            <a href="#">Privacy Notice</a>
            <a href="#">Consumer Health Data Privacy Disclosure</a>
            <a href="#">Your Ads Privacy Choices</a>
        </div>
        <br>
        <p>&copy; 1996-2026, Easy Shop, Inc. or its affiliates</p>
    </footer>

    <script>
        let cartCount = 0;

        function addToCart(productId, productName) {
            // Visual feedback
            const cartIcon = document.querySelector('.cart-icon');
            cartIcon.style.transform = 'scale(1.2)';
            setTimeout(() => {
                cartIcon.style.transform = 'scale(1)';
            }, 200);

            // Show notification
            showNotification(`"${productName}" added to cart!`);

            // Use the functional add_to_cart.php
            setTimeout(() => {
                window.location.href = `add_to_cart.php?id=${productId}`;
            }, 1000);
        }

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 80px;
                right: 20px;
                background: #1a8917;
                color: white;
                padding: 15px 25px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                z-index: 1000;
                animation: slideIn 0.3s ease;
            `;
            notification.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        function performSearch() {
            const query = document.getElementById('searchInput').value;
            if (query.trim()) {
                alert('Search functionality coming soon! Searching for: ' + query);
                // Implement search logic here
            }
        }

        // Add enter key support for search
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });

        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(400px); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(400px); opacity: 0; }
            }
            .cart-icon {
                transition: transform 0.2s ease;
            }
        `;
        document.head.appendChild(style);
    </script>

</body>

</html>