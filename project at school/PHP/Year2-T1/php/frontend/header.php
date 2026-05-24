<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
        }
        
        .container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #2c3e50;
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .user-avatar svg {
            width: 45px;
            height: 45px;
            fill: white;
        }
        
        .user-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .user-role {
            font-size: 13px;
            color: rgba(255,255,255,0.6);
        }
        
        .nav-menu {
            padding: 20px 0;
        }
        
        .nav-item {
            margin-bottom: 5px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .nav-link.active {
            background: #e74c3c;
            color: white;
        }
        
        .nav-link i {
            margin-right: 12px;
            font-size: 18px;
            width: 20px;
        }
        
        .nav-link.dropdown-toggle::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-left: auto;
            font-size: 12px;
            transition: transform 0.3s;
        }
        
        .nav-link.dropdown-toggle.open::after {
            transform: rotate(180deg);
        }
        
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: rgba(0,0,0,0.2);
        }
        
        .submenu.open {
            max-height: 500px;
        }
        
        .submenu a {
            padding: 12px 25px 12px 60px;
            font-size: 14px;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
            transition: margin-left 0.3s;
        }
        
        .top-bar {
            background: white;
            padding: 20px 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .page-title i {
            font-size: 28px;
            color: #e74c3c;
        }
        
        .page-title h1 {
            font-size: 26px;
            color: #2c3e50;
            font-weight: 600;
        }
        
        .page-subtitle {
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        .settings-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #e74c3c;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .settings-btn:hover {
            transform: rotate(90deg);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }
        
        .content-area {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        /* Utility Classes */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-success {
            background: #2ecc71;
            color: white;
        }
        
        .btn-success:hover {
            background: #27ae60;
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .btn-warning {
            background: #f39c12;
            color: white;
        }
        
        .btn-warning:hover {
            background: #e67e22;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="user-avatar">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                    </svg>
                </div>
                <div class="user-name">Admin</div>
                <div class="user-role">Administrator</div>
            </div>
            
            <nav class="nav-menu">
                <div class="nav-item">
                    <a href="home.php" class="nav-link <?php echo $current_page == 'home' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="#" class="nav-link dropdown-toggle" onclick="toggleDropdown(this)">
                        <i class="fas fa-file-invoice"></i>
                        <span>Invoice</span>
                    </a>
                    <div class="submenu">
                        <a href="new_invoice.php" class="nav-link">New Invoice</a>
                        <a href="manage_invoice.php" class="nav-link">Manage Invoice</a>
                    </div>
                </div>
                
                <div class="nav-item">
                    <a href="customers.php" class="nav-link <?php echo $current_page == 'customers' ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i>
                        <span>Customer</span>
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="#" class="nav-link dropdown-toggle" onclick="toggleDropdown(this)">
                        <i class="fas fa-pills"></i>
                        <span>Medicine</span>
                    </a>
                    <div class="submenu">
                        <a href="add_medicine.php" class="nav-link">Add Medicine</a>
                        <a href="manage_medicine.php" class="nav-link">Manage Medicine</a>
                        <a href="medicine_stock.php" class="nav-link">Manage Medicine Stock</a>
                    </div>
                </div>
                
                <div class="nav-item">
                    <a href="suppliers.php" class="nav-link <?php echo $current_page == 'suppliers' ? 'active' : ''; ?>">
                        <i class="fas fa-truck"></i>
                        <span>Supplier</span>
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="purchase.php" class="nav-link <?php echo $current_page == 'purchase' ? 'active' : ''; ?>">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Purchase</span>
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="report.php" class="nav-link <?php echo $current_page == 'report' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-bar"></i>
                        <span>Report</span>
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="#" class="nav-link dropdown-toggle" onclick="toggleDropdown(this)">
                        <i class="fas fa-search"></i>
                        <span>Search</span>
                    </a>
                    <div class="submenu">
                        <a href="search_invoice.php" class="nav-link">Invoice</a>
                        <a href="search_customer.php" class="nav-link">Customer</a>
                        <a href="search_medicine.php" class="nav-link">Medicine</a>
                        <a href="search_supplier.php" class="nav-link">Supplier</a>
                        <a href="search_purchase.php" class="nav-link">Purchase</a>
                    </div>
                </div>
                
                <div class="nav-item" style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
                    <a href="logout.php" class="nav-link" style="color: #e74c3c;">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <script>
                function toggleDropdown(element) {
                    event.preventDefault();
                    element.classList.toggle('open');
                    const submenu = element.nextElementSibling;
                    submenu.classList.toggle('open');
                }
            </script>
