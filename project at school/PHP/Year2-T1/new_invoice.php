<?php 
include 'header.php';

$conn = getConnection();

// Get next invoice number
$result = $conn->query("SELECT MAX(CAST(invoice_number AS UNSIGNED)) as max_num FROM invoices");
$next_invoice = ($result->fetch_assoc()['max_num'] ?? 0) + 1;

// Get customers for dropdown
$customers = $conn->query("SELECT * FROM customers ORDER BY customer_name");
$customer_list = [];
while($c = $customers->fetch_assoc()) {
    $customer_list[] = $c;
}

// Get medicines for dropdown
$medicines = $conn->query("SELECT m.*, s.supplier_name FROM medicines m LEFT JOIN suppliers s ON m.supplier_id = s.id WHERE m.quantity > 0 ORDER BY m.medicine_name");
$medicine_list = [];
while($m = $medicines->fetch_assoc()) {
    $medicine_list[] = $m;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_invoice'])) {
    $conn->begin_transaction();
    
    try {
        // Insert invoice
        $stmt = $conn->prepare("INSERT INTO invoices (invoice_number, customer_id, customer_name, address, contact_number, payment_type, total_amount, total_discount, net_total, paid_amount, change_amount, invoice_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissssddddds", 
            $_POST['invoice_number'],
            $_POST['customer_id'],
            $_POST['customer_name'],
            $_POST['address'],
            $_POST['contact_number'],
            $_POST['payment_type'],
            $_POST['total_amount'],
            $_POST['total_discount'],
            $_POST['net_total'],
            $_POST['paid_amount'],
            $_POST['change_amount'],
            $_POST['invoice_date']
        );
        $stmt->execute();
        $invoice_id = $conn->insert_id;
        $stmt->close();
        
        // Insert invoice items and update medicine quantity
        $items = json_decode($_POST['items_data'], true);
        foreach($items as $item) {
            $stmt = $conn->prepare("INSERT INTO invoice_items (invoice_id, medicine_id, medicine_name, batch_id, expiry_date, quantity, mrp, discount, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisssiddd",
                $invoice_id,
                $item['medicine_id'],
                $item['medicine_name'],
                $item['batch_id'],
                $item['expiry'],
                $item['quantity'],
                $item['mrp'],
                $item['discount'],
                $item['total']
            );
            $stmt->execute();
            $stmt->close();
            
            // Update medicine quantity
            $conn->query("UPDATE medicines SET quantity = quantity - {$item['quantity']} WHERE id = {$item['medicine_id']}");
        }
        
        $conn->commit();
        echo "<script>alert('Invoice saved successfully!'); window.location.href='manage_invoice.php';</script>";
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Error saving invoice: " . $e->getMessage() . "');</script>";
    }
}

$conn->close();
?>

<div class="top-bar">
    <div class="page-title">
        <i class="fas fa-file-invoice"></i>
        <div>
            <h1>New Invoice</h1>
            <p class="page-subtitle">Create New Invoice</p>
        </div>
    </div>
    <button class="settings-btn">
        <i class="fas fa-cog"></i>
    </button>
</div>

<style>
    .invoice-form {
        background: white;
        padding: 30px;
        border-radius: 12px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
    }
    
    .form-label {
        font-weight: 500;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-control {
        padding: 10px 15px;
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
    
    .form-control:disabled {
        background: #f5f5f5;
        cursor: not-allowed;
    }
    
    .customer-info {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
    }
    
    .info-label {
        font-size: 12px;
        color: #7f8c8d;
        margin-bottom: 5px;
    }
    
    .info-value {
        font-weight: 500;
        color: #2c3e50;
    }
    
    .medicine-section {
        margin-bottom: 30px;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #3498db;
    }
    
    .medicine-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    
    .medicine-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .medicine-table th {
        padding: 12px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
    }
    
    .medicine-table tbody tr {
        border-bottom: 1px solid #e0e0e0;
    }
    
    .medicine-table td {
        padding: 10px;
    }
    
    .medicine-table input {
        width: 100%;
        padding: 8px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
    }
    
    .btn-add-row {
        background: #2ecc71;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
    }
    
    .btn-add-row:hover {
        background: #27ae60;
    }
    
    .btn-remove {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
    }
    
    .totals-section {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 8px;
        margin-bottom: 25px;
    }
    
    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #e0e0e0;
        font-size: 16px;
    }
    
    .total-row.grand {
        border-bottom: none;
        font-size: 20px;
        font-weight: 700;
        color: #2c3e50;
        padding-top: 20px;
        border-top: 3px solid #3498db;
    }
    
    .total-label {
        font-weight: 500;
    }
    
    .total-value {
        font-weight: 600;
        color: #3498db;
    }
    
    .grand .total-value {
        color: #2ecc71;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px 40px;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
        transition: all 0.3s;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }
</style>

<div class="content-area">
    <form method="POST" id="invoiceForm">
        <input type="hidden" name="save_invoice" value="1">
        <input type="hidden" name="items_data" id="itemsData">
        
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Customer Name :</label>
                <select class="form-control" id="customerSelect" onchange="loadCustomerData()" required>
                    <option value="">-- Select Customer --</option>
                    <?php foreach($customer_list as $customer): ?>
                        <option value="<?php echo $customer['id']; ?>" 
                                data-address="<?php echo htmlspecialchars($customer['address']); ?>"
                                data-contact="<?php echo htmlspecialchars($customer['contact_number']); ?>"
                                data-name="<?php echo htmlspecialchars($customer['customer_name']); ?>">
                            <?php echo htmlspecialchars($customer['customer_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="button" class="btn btn-primary" style="margin-top: 10px; padding: 8px;" onclick="window.open('customers.php', '_blank')">
                    <i class="fas fa-plus"></i> New Customer
                </button>
            </div>
            
            <div class="form-group">
                <label class="form-label">Address :</label>
                <input type="text" name="address" id="customerAddress" class="form-control" readonly>
            </div>
            
            <div class="form-group">
                <label class="form-label">Invoice Number :</label>
                <input type="text" name="invoice_number" class="form-control" value="<?php echo $next_invoice; ?>" readonly>
            </div>
            
            <div class="form-group">
                <label class="form-label">Payment Type :</label>
                <select name="payment_type" class="form-control" required>
                    <option value="Cash Payment">Cash Payment</option>
                    <option value="Card Payment">Card Payment</option>
                    <option value="UPI Payment">UPI Payment</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Date :</label>
                <input type="date" name="invoice_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
        </div>
        
        <input type="hidden" name="customer_id" id="customerId">
        <input type="hidden" name="customer_name" id="customerName">
        
        <div class="customer-info" id="customerInfo" style="display: none;">
            <div class="info-item">
                <div class="info-label">Contact Number :</div>
                <div class="info-value" id="customerContact">-</div>
                <input type="hidden" name="contact_number" id="contactNumberInput">
            </div>
        </div>
        
        <div class="medicine-section">
            <h3 class="section-title">Medicine Details</h3>
            
            <button type="button" class="btn-add-row" onclick="addRow()">
                <i class="fas fa-plus-circle"></i> Add Medicine
            </button>
            
            <div style="overflow-x: auto;">
                <table class="medicine-table" id="medicineTable">
                    <thead>
                        <tr>
                            <th>Medicine Name</th>
                            <th>Batch ID</th>
                            <th>Ava.Qty.</th>
                            <th>Expiry</th>
                            <th>Quantity</th>
                            <th>MRP</th>
                            <th>Discount(%)</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="medicineTableBody">
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="totals-section">
            <div class="total-row">
                <span class="total-label">Total Amount:</span>
                <span class="total-value">Rs. <span id="totalAmount">0</span></span>
            </div>
            <input type="hidden" name="total_amount" id="totalAmountInput" value="0">
            
            <div class="total-row">
                <span class="total-label">Total Discount:</span>
                <span class="total-value">Rs. <span id="totalDiscount">0</span></span>
            </div>
            <input type="hidden" name="total_discount" id="totalDiscountInput" value="0">
            
            <div class="total-row grand">
                <span class="total-label">Net Total:</span>
                <span class="total-value">Rs. <span id="netTotal">0</span></span>
            </div>
            <input type="hidden" name="net_total" id="netTotalInput" value="0">
            
            <div class="form-row" style="margin-top: 20px;">
                <div class="form-group">
                    <label class="form-label">Paid Amount :</label>
                    <input type="number" step="0.01" name="paid_amount" id="paidAmount" class="form-control" oninput="calculateChange()" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Change :</label>
                    <input type="number" step="0.01" name="change_amount" id="changeAmount" class="form-control" readonly>
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn-save">
            <i class="fas fa-save"></i> Save Invoice
        </button>
    </form>
</div>

<script>
const medicineList = <?php echo json_encode($medicine_list); ?>;
let rowCount = 0;

function loadCustomerData() {
    const select = document.getElementById('customerSelect');
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        document.getElementById('customerId').value = option.value;
        document.getElementById('customerName').value = option.dataset.name;
        document.getElementById('customerAddress').value = option.dataset.address;
        document.getElementById('customerContact').textContent = option.dataset.contact;
        document.getElementById('contactNumberInput').value = option.dataset.contact;
        document.getElementById('customerInfo').style.display = 'grid';
    } else {
        document.getElementById('customerInfo').style.display = 'none';
    }
}

function addRow() {
    rowCount++;
    const tbody = document.getElementById('medicineTableBody');
    const row = tbody.insertRow();
    row.id = `row_${rowCount}`;
    
    row.innerHTML = `
        <td>
            <select class="medicine-select" onchange="loadMedicineData(${rowCount})" data-row="${rowCount}">
                <option value="">Select Medicine</option>
                ${medicineList.map(m => `<option value="${m.id}" 
                    data-batch="${m.batch_id || ''}" 
                    data-qty="${m.quantity}"
                    data-expiry="${m.expiry_date || ''}"
                    data-mrp="${m.mrp}"
                    data-name="${m.medicine_name}">${m.medicine_name}</option>`).join('')}
            </select>
        </td>
        <td><input type="text" class="batch-id" readonly data-row="${rowCount}"></td>
        <td><input type="text" class="available-qty" readonly data-row="${rowCount}"></td>
        <td><input type="text" class="expiry" readonly data-row="${rowCount}"></td>
        <td><input type="number" class="quantity" value="0" min="0" oninput="calculateRowTotal(${rowCount})" data-row="${rowCount}"></td>
        <td><input type="number" step="0.01" class="mrp" value="0" readonly data-row="${rowCount}"></td>
        <td><input type="number" step="0.01" class="discount" value="0" min="0" max="100" oninput="calculateRowTotal(${rowCount})" data-row="${rowCount}"></td>
        <td><input type="number" step="0.01" class="row-total" value="0" readonly data-row="${rowCount}"></td>
        <td><button type="button" class="btn-remove" onclick="removeRow(${rowCount})"><i class="fas fa-trash"></i></button></td>
    `;
}

function loadMedicineData(rowId) {
    const select = document.querySelector(`select[data-row="${rowId}"]`);
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        document.querySelector(`.batch-id[data-row="${rowId}"]`).value = option.dataset.batch;
        document.querySelector(`.available-qty[data-row="${rowId}"]`).value = option.dataset.qty;
        document.querySelector(`.expiry[data-row="${rowId}"]`).value = option.dataset.expiry;
        document.querySelector(`.mrp[data-row="${rowId}"]`).value = option.dataset.mrp;
        calculateRowTotal(rowId);
    }
}

function calculateRowTotal(rowId) {
    const quantity = parseFloat(document.querySelector(`.quantity[data-row="${rowId}"]`).value) || 0;
    const mrp = parseFloat(document.querySelector(`.mrp[data-row="${rowId}"]`).value) || 0;
    const discount = parseFloat(document.querySelector(`.discount[data-row="${rowId}"]`).value) || 0;
    
    const available = parseFloat(document.querySelector(`.available-qty[data-row="${rowId}"]`).value) || 0;
    if (quantity > available) {
        alert('Quantity exceeds available stock!');
        document.querySelector(`.quantity[data-row="${rowId}"]`).value = available;
        return;
    }
    
    const subtotal = quantity * mrp;
    const discountAmount = (subtotal * discount) / 100;
    const total = subtotal - discountAmount;
    
    document.querySelector(`.row-total[data-row="${rowId}"]`).value = total.toFixed(2);
    calculateGrandTotal();
}

function calculateGrandTotal() {
    let totalAmount = 0;
    let totalDiscount = 0;
    
    document.querySelectorAll('.quantity').forEach((input, index) => {
        const quantity = parseFloat(input.value) || 0;
        const mrp = parseFloat(document.querySelectorAll('.mrp')[index].value) || 0;
        const discount = parseFloat(document.querySelectorAll('.discount')[index].value) || 0;
        
        const subtotal = quantity * mrp;
        const discountAmount = (subtotal * discount) / 100;
        
        totalAmount += subtotal;
        totalDiscount += discountAmount;
    });
    
    const netTotal = totalAmount - totalDiscount;
    
    document.getElementById('totalAmount').textContent = totalAmount.toFixed(0);
    document.getElementById('totalDiscount').textContent = totalDiscount.toFixed(0);
    document.getElementById('netTotal').textContent = netTotal.toFixed(0);
    
    document.getElementById('totalAmountInput').value = totalAmount.toFixed(2);
    document.getElementById('totalDiscountInput').value = totalDiscount.toFixed(2);
    document.getElementById('netTotalInput').value = netTotal.toFixed(2);
    
    calculateChange();
}

function calculateChange() {
    const netTotal = parseFloat(document.getElementById('netTotalInput').value) || 0;
    const paidAmount = parseFloat(document.getElementById('paidAmount').value) || 0;
    const change = paidAmount - netTotal;
    document.getElementById('changeAmount').value = change >= 0 ? change.toFixed(2) : '0.00';
}

function removeRow(rowId) {
    const row = document.getElementById(`row_${rowId}`);
    if (row) {
        row.remove();
        calculateGrandTotal();
    }
}

document.getElementById('invoiceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const items = [];
    document.querySelectorAll('.medicine-select').forEach((select, index) => {
        if (select.value) {
            const option = select.options[select.selectedIndex];
            const rowId = select.dataset.row;
            items.push({
                medicine_id: select.value,
                medicine_name: option.dataset.name,
                batch_id: document.querySelector(`.batch-id[data-row="${rowId}"]`).value,
                expiry: document.querySelector(`.expiry[data-row="${rowId}"]`).value,
                quantity: document.querySelector(`.quantity[data-row="${rowId}"]`).value,
                mrp: document.querySelector(`.mrp[data-row="${rowId}"]`).value,
                discount: document.querySelector(`.discount[data-row="${rowId}"]`).value,
                total: document.querySelector(`.row-total[data-row="${rowId}"]`).value
            });
        }
    });
    
    if (items.length === 0) {
        alert('Please add at least one medicine!');
        return;
    }
    
    document.getElementById('itemsData').value = JSON.stringify(items);
    this.submit();
});

// Add first row on load
addRow();
</script>

<?php include 'footer.php'; ?>
