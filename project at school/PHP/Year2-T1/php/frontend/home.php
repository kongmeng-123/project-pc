<?php include 'header.php'; 

// Get statistics
$conn = getConnection();

$total_customers = $conn->query("SELECT COUNT(*) as count FROM customers")->fetch_assoc()['count'];
$total_suppliers = $conn->query("SELECT COUNT(*) as count FROM suppliers")->fetch_assoc()['count'];
$total_medicines = $conn->query("SELECT COUNT(*) as count FROM medicines")->fetch_assoc()['count'];
$out_of_stock = $conn->query("SELECT COUNT(*) as count FROM medicines WHERE quantity <= 10")->fetch_assoc()['count'];
$expired = $conn->query("SELECT COUNT(*) as count FROM medicines WHERE expiry_date < CURDATE()")->fetch_assoc()['count'];
$total_invoices = $conn->query("SELECT COUNT(*) as count FROM invoices")->fetch_assoc()['count'];

$today_sales = $conn->query("SELECT COALESCE(SUM(net_total), 0) as total FROM invoices WHERE DATE(invoice_date) = CURDATE()")->fetch_assoc()['total'];
$today_purchase = $conn->query("SELECT COALESCE(SUM(grand_total), 0) as total FROM purchases WHERE DATE(purchase_date) = CURDATE()")->fetch_assoc()['total'];

$conn->close();
?>

<div class="top-bar">
    <div class="page-title">
        <i class="fas fa-home"></i>
        <div>
            <h1>Dashboard</h1>
            <p class="page-subtitle">Home</p>
        </div>
    </div>
    <button class="settings-btn">
        <i class="fas fa-cog"></i>
    </button>
</div>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-left: 4px solid;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .stat-card:hover::before {
        opacity: 1;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .stat-card.blue { border-left-color: #3498db; }
    .stat-card.green { border-left-color: #2ecc71; }
    .stat-card.orange { border-left-color: #f39c12; }
    .stat-card.red { border-left-color: #e74c3c; }
    .stat-card.purple { border-left-color: #9b59b6; }
    .stat-card.teal { border-left-color: #1abc9c; }
    
    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .stat-number {
        font-size: 36px;
        font-weight: 700;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
    }
    
    .blue .stat-icon { background: #3498db; }
    .green .stat-icon { background: #2ecc71; }
    .orange .stat-icon { background: #f39c12; }
    .red .stat-icon { background: #e74c3c; }
    .purple .stat-icon { background: #9b59b6; }
    .teal .stat-icon { background: #1abc9c; }
    
    .stat-label {
        font-size: 14px;
        color: #7f8c8d;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .report-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 30px;
        color: white;
        margin-bottom: 40px;
    }
    
    .report-title {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 25px;
    }
    
    .report-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    
    .report-item {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border-radius: 10px;
        padding: 20px;
    }
    
    .report-item-label {
        font-size: 14px;
        opacity: 0.9;
        margin-bottom: 10px;
    }
    
    .report-item-value {
        font-size: 28px;
        font-weight: 700;
    }
    
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }
    
    .action-card {
        background: white;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s;
        cursor: pointer;
        text-decoration: none;
        color: #2c3e50;
    }
    
    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .action-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        color: white;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .action-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 8px;
    }
    
    .action-description {
        font-size: 13px;
        color: #7f8c8d;
    }
</style>

<div class="content-area">
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-number"><?php echo $total_customers; ?> <i class="fas fa-arrow-up" style="font-size: 18px; color: #2ecc71;"></i></div>
            <div class="stat-label">Total Customer</div>
        </div>
        
        <div class="stat-card green">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-truck"></i>
                </div>
            </div>
            <div class="stat-number"><?php echo $total_suppliers; ?> <i class="fas fa-arrow-up" style="font-size: 18px; color: #2ecc71;"></i></div>
            <div class="stat-label">Total Supplier</div>
        </div>
        
        <div class="stat-card orange">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-pills"></i>
                </div>
            </div>
            <div class="stat-number"><?php echo $total_medicines; ?> <i class="fas fa-arrow-up" style="font-size: 18px; color: #2ecc71;"></i></div>
            <div class="stat-label">Total Medicine</div>
        </div>
        
        <div class="stat-card red">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
            <div class="stat-number"><?php echo $out_of_stock; ?> <i class="fas fa-arrow-up" style="font-size: 18px; color: #e74c3c;"></i></div>
            <div class="stat-label">Out of Stock</div>
        </div>
        
        <div class="stat-card purple">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-calendar-times"></i>
                </div>
            </div>
            <div class="stat-number"><?php echo $expired; ?> <i class="fas fa-arrow-up" style="font-size: 18px; color: #e74c3c;"></i></div>
            <div class="stat-label">Expired</div>
        </div>
        
        <div class="stat-card teal">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </div>
            <div class="stat-number"><?php echo $total_invoices; ?> <i class="fas fa-arrow-up" style="font-size: 18px; color: #2ecc71;"></i></div>
            <div class="stat-label">Total Invoice</div>
        </div>
    </div>
    
    <!-- Today's Report -->
    <div class="report-card">
        <div class="report-title">Todays Report</div>
        <div class="report-grid">
            <div class="report-item">
                <div class="report-item-label">Total Sales</div>
                <div class="report-item-value">Rs. <?php echo number_format($today_sales, 0); ?></div>
            </div>
            <div class="report-item">
                <div class="report-item-label">Total Purchase</div>
                <div class="report-item-value">Rs. <?php echo number_format($today_purchase, 0); ?></div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="new_invoice.php" class="action-card">
            <div class="action-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="action-title">Create New Invoice</div>
            <div class="action-description">Generate a new invoice for customers</div>
        </a>
        
        <a href="customers.php" class="action-card">
            <div class="action-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <div class="action-title">Add New Customer</div>
            <div class="action-description">Register a new customer</div>
        </a>
        
        <a href="add_medicine.php" class="action-card">
            <div class="action-icon">
                <i class="fas fa-pills"></i>
            </div>
            <div class="action-title">Add New Medicine</div>
            <div class="action-description">Add medicine to inventory</div>
        </a>
        
        <a href="suppliers.php" class="action-card">
            <div class="action-icon">
                <i class="fas fa-truck-loading"></i>
            </div>
            <div class="action-title">Add New Supplier</div>
            <div class="action-description">Register a new supplier</div>
        </a>
        
        <a href="purchase.php" class="action-card">
            <div class="action-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="action-title">Add New Purchase</div>
            <div class="action-description">Record new purchase order</div>
        </a>
        
        <a href="report.php" class="action-card">
            <div class="action-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="action-title">Sales Report</div>
            <div class="action-description">View sales statistics</div>
        </a>
        
        <a href="report.php" class="action-card">
            <div class="action-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="action-title">Purchase Report</div>
            <div class="action-description">View purchase history</div>
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>
