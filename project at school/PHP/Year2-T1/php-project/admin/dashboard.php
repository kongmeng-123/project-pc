<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Product.php';
require_once '../classes/Order.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$productObj = new Product($pdo);
$orderObj = new Order($pdo);

$totalProducts = $productObj->getProductCount();
$totalOrders = $orderObj->getOrderCount();
$totalRevenue = $orderObj->getTotalRevenue();
$recentOrders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar h2 {
            margin-bottom: 30px;
            text-align: center;
            font-size: 1.5rem;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar li {
            margin-bottom: 10px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #2c3e50;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #667eea;
        }

        .stat-card h3 {
            color: #7f8c8d;
            margin-bottom: 10px;
        }

        .stat-card .value {
            font-size: 2rem;
            color: #2c3e50;
            font-weight: bold;
        }

        .orders-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .orders-section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #ecf0f1;
        }

        table tr:hover {
            background: #f9f9f9;
        }

        .status {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9rem;
        }

        .status.pending {
            background: #f39c12;
            color: white;
        }

        .status.completed {
            background: #27ae60;
            color: white;
        }

        .status.cancelled {
            background: #e74c3c;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="sidebar">
            <h2><i class="fas fa-shield-alt"></i> Admin</h2>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="categories.php"><i class="fas fa-tag"></i> Categories</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-box"></i>
                    <h3>Total Products</h3>
                    <div class="value"><?php echo $totalProducts; ?></div>
                </div>

                <div class="stat-card">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Total Orders</h3>
                    <div class="value"><?php echo $totalOrders; ?></div>
                </div>

                <div class="stat-card">
                    <i class="fas fa-dollar-sign"></i>
                    <h3>Total Revenue</h3>
                    <div class="value">$<?php echo number_format($totalRevenue, 2); ?></div>
                </div>
            </div>

            <div class="orders-section">
                <h2>Recent Orders</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>User ID</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo $order['user_id']; ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td><span class="status <?php echo strtolower($order['status']); ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
display: flex;
}

/* Sidebar */
.sidebar {
width: 260px;
background: #2c3e50;
color: white;
min-height: 100vh;
position: fixed;
left: 0;
top: 0;
transition: all 0.3s;
z-index: 1000;
}

.sidebar-header {
padding: 20px;
background: #1a252f;
border-bottom: 1px solid #34495e;
}

.sidebar-header h2 {
font-size: 1.5rem;
color: #febd69;
}

.sidebar-menu {
list-style: none;
padding: 20px 0;
}

.sidebar-menu li {
padding: 0;
}

.sidebar-menu a {
display: flex;
align-items: center;
padding: 15px 25px;
color: #ecf0f1;
text-decoration: none;
transition: all 0.3s;
}

.sidebar-menu a:hover, .sidebar-menu a.active {
background: #34495e;
border-left: 4px solid #febd69;
}

.sidebar-menu a i {
margin-right: 15px;
width: 20px;
}

/* Main Content */
.main-content {
margin-left: 260px;
width: calc(100% - 260px);
padding: 20px;
}

/* Top Bar */
.topbar {
background: white;
padding: 15px 30px;
border-radius: 10px;
box-shadow: 0 2px 10px rgba(0,0,0,0.1);
display: flex;
justify-content: space-between;
align-items: center;
margin-bottom: 30px;
}

.topbar h1 {
color: #2c3e50;
font-size: 1.8rem;
}

.admin-info {
display: flex;
align-items: center;
gap: 15px;
}

.admin-avatar {
width: 40px;
height: 40px;
border-radius: 50%;
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
display: flex;
align-items: center;
justify-content: center;
color: white;
font-weight: bold;
}

.logout-btn {
background: #e74c3c;
color: white;
border: none;
padding: 8px 20px;
border-radius: 5px;
cursor: pointer;
transition: all 0.3s;
}

.logout-btn:hover {
background: #c0392b;
}

/* Statistics Cards */
.stats-grid {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
gap: 20px;
margin-bottom: 30px;
}

.stat-card {
background: white;
padding: 25px;
border-radius: 10px;
box-shadow: 0 2px 10px rgba(0,0,0,0.1);
display: flex;
justify-content: space-between;
align-items: center;
transition: transform 0.3s;
}

.stat-card:hover {
transform: translateY(-5px);
}

.stat-info h3 {
color: #7f8c8d;
font-size: 0.9rem;
margin-bottom: 10px;
text-transform: uppercase;
}

.stat-info .number {
font-size: 2rem;
font-weight: bold;
color: #2c3e50;
}

.stat-icon {
width: 70px;
height: 70px;
border-radius: 10px;
display: flex;
align-items: center;
justify-content: center;
font-size: 2rem;
}

.stat-card.products .stat-icon {
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
color: white;
}

.stat-card.orders .stat-icon {
background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
color: white;
}

.stat-card.revenue .stat-icon {
background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
color: white;
}

.stat-card.users .stat-icon {
background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
color: white;
}

/* Recent Orders Table */
.section {
background: white;
padding: 25px;
border-radius: 10px;
box-shadow: 0 2px 10px rgba(0,0,0,0.1);
margin-bottom: 30px;
}

.section-header {
display: flex;
justify-content: space-between;
align-items: center;
margin-bottom: 20px;
padding-bottom: 15px;
border-bottom: 2px solid #ecf0f1;
}

.section-header h2 {
color: #2c3e50;
font-size: 1.5rem;
}

.btn {
padding: 10px 20px;
border: none;
border-radius: 5px;
cursor: pointer;
text-decoration: none;
display: inline-block;
transition: all 0.3s;
font-size: 0.9rem;
}

.btn-primary {
background: #3498db;
color: white;
}

.btn-primary:hover {
background: #2980b9;
}

table {
width: 100%;
border-collapse: collapse;
}

table thead {
background: #ecf0f1;
}

table th, table td {
padding: 15px;
text-align: left;
border-bottom: 1px solid #ecf0f1;
}

table th {
font-weight: 600;
color: #2c3e50;
text-transform: uppercase;
font-size: 0.85rem;
}

table tbody tr:hover {
background: #f8f9fa;
}

.status-badge {
padding: 5px 12px;
border-radius: 20px;
font-size: 0.8rem;
font-weight: 600;
}

.status-pending {
background: #fff3cd;
color: #856404;
}

.status-completed {
background: #d4edda;
color: #155724;
}

.status-cancelled {
background: #f8d7da;
color: #721c24;
}

/* Responsive */
@media (max-width: 768px) {
.sidebar {
width: 0;
overflow: hidden;
}

.sidebar.active {
width: 260px;
}

.main-content {
margin-left: 0;
width: 100%;
}

.stats-grid {
grid-template-columns: 1fr;
}
}

/* Charts Container */
.charts-grid {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
gap: 20px;
margin-bottom: 30px;
}

.chart-container {
background: white;
padding: 25px;
border-radius: 10px;
box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.chart-container h3 {
margin-bottom: 20px;
color: #2c3e50;
}
</style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-store"></i> Admin Panel</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="staff.php"><i class="fas fa-user-tie"></i> Staff Management</a></li>
            <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Store</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <h1>Dashboard Overview</h1>
            <div class="admin-info">
                <div class="admin-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_name'] ?? 'Admin', 0, 1)); ?>
                </div>
                <span><?php echo $_SESSION['admin_name'] ?? 'Administrator'; ?></span>
                <button class="logout-btn" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card products">
                <div class="stat-info">
                    <h3>Total Products</h3>
                    <div class="number"><?php echo $totalProducts; ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
            </div>

            <div class="stat-card orders">
                <div class="stat-info">
                    <h3>Total Orders</h3>
                    <div class="number"><?php echo $totalOrders; ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>

            <div class="stat-card revenue">
                <div class="stat-info">
                    <h3>Total Revenue</h3>
                    <div class="number">$<?php echo number_format($totalRevenue, 2); ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>

            <div class="stat-card users">
                <div class="stat-info">
                    <h3>Total Users</h3>
                    <div class="number"><?php echo $totalUsers; ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="section">
            <div class="section-header">
                <h2><i class="fas fa-clock"></i> Recent Orders</h2>
                <a href="orders.php" class="btn btn-primary">View All Orders</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentOrders)): ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['email'] ?? 'Guest'); ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.85rem;">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px;">No orders yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }

        // Auto-refresh stats every 30 seconds
        setInterval(() => {
            location.reload();
        }, 30000);
    </script>
</body>

</html>