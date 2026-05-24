<?php 
include 'header.php';

$conn = getConnection();

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $stmt = $conn->prepare("DELETE FROM invoices WHERE id=?");
    $stmt->bind_param("i", $_POST['id']);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_invoice.php");
    exit();
}

// Get all invoices with filters
$search_invoice = $_GET['search_invoice'] ?? '';
$search_customer = $_GET['search_customer'] ?? '';
$search_date = $_GET['search_date'] ?? '';

$query = "SELECT * FROM invoices WHERE 1=1";
$params = [];
$types = '';

if ($search_invoice) {
    $query .= " AND invoice_number LIKE ?";
    $params[] = "%$search_invoice%";
    $types .= 's';
}
if ($search_customer) {
    $query .= " AND customer_name LIKE ?";
    $params[] = "%$search_customer%";
    $types .= 's';
}
if ($search_date) {
    $query .= " AND invoice_date = ?";
    $params[] = $search_date;
    $types .= 's';
}

$query .= " ORDER BY id DESC";

if ($params) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $invoices = $stmt->get_result();
} else {
    $invoices = $conn->query($query);
}
?>

<div class="top-bar">
    <div class="page-title">
        <i class="fas fa-file-invoice"></i>
        <div>
            <h1>Manage Invoice</h1>
            <p class="page-subtitle">Manage Existing Invoice</p>
        </div>
    </div>
    <button class="settings-btn">
        <i class="fas fa-cog"></i>
    </button>
</div>

<style>
    .search-bar {
        margin-bottom: 25px;
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .search-input {
        flex: 1;
        min-width: 200px;
        padding: 12px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #3498db;
    }
    
    .refresh-btn {
        background: #2ecc71;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: none;
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .refresh-btn:hover {
        transform: rotate(180deg);
        box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
    }
    
    .table-container {
        overflow-x: auto;
        margin-top: 20px;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }
    
    thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    
    tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.3s;
    }
    
    tbody tr:hover {
        background: #f8f9fa;
    }
    
    td {
        padding: 15px;
        font-size: 14px;
        color: #2c3e50;
    }
    
    .action-btns {
        display: flex;
        gap: 8px;
    }
    
    .btn-icon {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        color: white;
    }
    
    .btn-view {
        background: #f39c12;
    }
    
    .btn-view:hover {
        background: #e67e22;
        transform: scale(1.1);
    }
    
    .btn-delete {
        background: #e74c3c;
    }
    
    .btn-delete:hover {
        background: #c0392b;
        transform: scale(1.1);
    }
</style>

<div class="content-area">
    <div class="search-bar">
        <label style="font-weight: 600; color: #2c3e50;">Search :</label>
        <input type="text" class="search-input" placeholder="By Invoice Nuber" id="searchInvoice" value="<?php echo htmlspecialchars($search_invoice); ?>">
        <input type="text" class="search-input" placeholder="By Customer Name" id="searchCustomer" value="<?php echo htmlspecialchars($search_customer); ?>">
        <label style="font-weight: 600; color: #2c3e50;">By Invoice Date :</label>
        <input type="date" class="search-input" style="flex: 0.5;" id="searchDate" value="<?php echo htmlspecialchars($search_date); ?>">
        <button class="refresh-btn" onclick="refreshSearch()">
            <i class="fas fa-sync-alt"></i>
        </button>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SL.</th>
                    <th>Invoice No</th>
                    <th>Customer Name</th>
                    <th>Date</th>
                    <th>Total Amount</th>
                    <th>Total Discount</th>
                    <th>Net Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sl = 1;
                while ($row = $invoices->fetch_assoc()): 
                ?>
                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><?php echo htmlspecialchars($row['invoice_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td><?php echo date('Y-m-d', strtotime($row['invoice_date'])); ?></td>
                    <td><?php echo number_format($row['total_amount'], 0); ?></td>
                    <td><?php echo number_format($row['total_discount'], 0); ?></td>
                    <td><?php echo number_format($row['net_total'], 0); ?></td>
                    <td>
                        <div class="action-btns">
                            <button class="btn-icon btn-view" onclick="viewInvoice(<?php echo $row['id']; ?>)">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-icon btn-delete" onclick="deleteInvoice(<?php echo $row['id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function viewInvoice(id) {
    window.open('view_invoice.php?id=' + id, '_blank');
}

function deleteInvoice(id) {
    if (confirm('Are you sure you want to delete this invoice?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function refreshSearch() {
    const invoice = document.getElementById('searchInvoice').value;
    const customer = document.getElementById('searchCustomer').value;
    const date = document.getElementById('searchDate').value;
    
    const params = new URLSearchParams();
    if (invoice) params.append('search_invoice', invoice);
    if (customer) params.append('search_customer', customer);
    if (date) params.append('search_date', date);
    
    window.location.href = 'manage_invoice.php?' + params.toString();
}

// Enter key search
document.querySelectorAll('.search-input').forEach(input => {
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            refreshSearch();
        }
    });
});
</script>

<?php 
$conn->close();
include 'footer.php'; 
?>
