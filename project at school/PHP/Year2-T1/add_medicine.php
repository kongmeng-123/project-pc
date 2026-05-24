<?php 
include 'header.php';

$conn = getConnection();

// Get suppliers for dropdown
$suppliers = $conn->query("SELECT id, supplier_name FROM suppliers ORDER BY supplier_name");

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO medicines (medicine_name, generic_name, packing, supplier_id, quantity, mrp, rate, expiry_date, batch_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiiddss", 
        $_POST['medicine_name'], 
        $_POST['generic_name'], 
        $_POST['packing'], 
        $_POST['supplier_id'],
        $_POST['quantity'],
        $_POST['mrp'],
        $_POST['rate'],
        $_POST['expiry_date'],
        $_POST['batch_id']
    );
    
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> ' . htmlspecialchars($_POST['medicine_name']) . ' added...</div>';
    } else {
        $message = '<div class="alert alert-error"><i class="fas fa-times-circle"></i> Error adding medicine!</div>';
    }
    $stmt->close();
}
?>

<div class="top-bar">
    <div class="page-title">
        <i class="fas fa-pills"></i>
        <div>
            <h1>Add Medicine</h1>
            <p class="page-subtitle">Add New Medicine</p>
        </div>
    </div>
    <button class="settings-btn">
        <i class="fas fa-cog"></i>
    </button>
</div>

<style>
    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideDown 0.3s ease-out;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #dc3545;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #2c3e50;
        font-size: 14px;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #3498db;
    }
    
    select.form-control {
        cursor: pointer;
    }
    
    .add-supplier-link {
        color: #2ecc71;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 8px;
        transition: color 0.3s;
    }
    
    .add-supplier-link:hover {
        color: #27ae60;
    }
    
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        padding-top: 30px;
        border-top: 2px solid #f0f0f0;
    }
</style>

<div class="content-area">
    <?php echo $message; ?>
    
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Medicine Name :</label>
                <input type="text" name="medicine_name" class="form-control" placeholder="Paracetamol" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Packing :</label>
                <input type="text" name="packing" class="form-control" placeholder="50" required>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Generic Name :</label>
            <input type="text" name="generic_name" class="form-control" placeholder="Para Cetamol" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">Supplier :</label>
            <select name="supplier_id" class="form-control" required>
                <option value="">-- Select Supplier --</option>
                <?php while($supplier = $suppliers->fetch_assoc()): ?>
                    <option value="<?php echo $supplier['id']; ?>">
                        <?php echo htmlspecialchars($supplier['supplier_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <a href="suppliers.php" class="add-supplier-link">
                <i class="fas fa-plus-circle"></i> Add New Supplier
            </a>
        </div>
        
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Quantity :</label>
                <input type="number" name="quantity" class="form-control" placeholder="100" value="0" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">MRP :</label>
                <input type="number" step="0.01" name="mrp" class="form-control" placeholder="50.00" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Rate :</label>
                <input type="number" step="0.01" name="rate" class="form-control" placeholder="45.00" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Expiry Date :</label>
                <input type="date" name="expiry_date" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Batch ID :</label>
                <input type="text" name="batch_id" class="form-control" placeholder="BATCH001" required>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-success" style="flex: 1;">
                <i class="fas fa-save"></i> ADD
            </button>
            <button type="reset" class="btn btn-danger">
                <i class="fas fa-undo"></i> Reset
            </button>
        </div>
    </form>
</div>

<?php 
$conn->close();
include 'footer.php'; 
?>
