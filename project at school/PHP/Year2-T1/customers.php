<?php 
include 'header.php';

$conn = getConnection();

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $stmt = $conn->prepare("INSERT INTO customers (customer_name, contact_number, address, doctor_name, doctor_address) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $_POST['customer_name'], $_POST['contact_number'], $_POST['address'], $_POST['doctor_name'], $_POST['doctor_address']);
            $stmt->execute();
            $stmt->close();
        } elseif ($_POST['action'] == 'edit') {
            $stmt = $conn->prepare("UPDATE customers SET customer_name=?, contact_number=?, address=?, doctor_name=?, doctor_address=? WHERE id=?");
            $stmt->bind_param("sssssi", $_POST['customer_name'], $_POST['contact_number'], $_POST['address'], $_POST['doctor_name'], $_POST['doctor_address'], $_POST['id']);
            $stmt->execute();
            $stmt->close();
        } elseif ($_POST['action'] == 'delete') {
            $stmt = $conn->prepare("DELETE FROM customers WHERE id=?");
            $stmt->bind_param("i", $_POST['id']);
            $stmt->execute();
            $stmt->close();
        }
        header("Location: customers.php");
        exit();
    }
}

// Get all customers
$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM customers WHERE customer_name LIKE ? ORDER BY id DESC");
    $search_param = "%$search%";
    $stmt->bind_param("s", $search_param);
    $stmt->execute();
    $customers = $stmt->get_result();
} else {
    $customers = $conn->query("SELECT * FROM customers ORDER BY id DESC");
}
?>

<div class="top-bar">
    <div class="page-title">
        <i class="fas fa-users"></i>
        <div>
            <h1>Manage Customer</h1>
            <p class="page-subtitle">Manage Existing Customer</p>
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
    }
    
    .search-input {
        flex: 1;
        padding: 12px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #3498db;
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
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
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
    
    .btn-edit {
        background: #3498db;
    }
    
    .btn-edit:hover {
        background: #2980b9;
        transform: scale(1.1);
    }
    
    .btn-delete {
        background: #e74c3c;
    }
    
    .btn-delete:hover {
        background: #c0392b;
        transform: scale(1.1);
    }
    
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        backdrop-filter: blur(5px);
        z-index: 10000;
        align-items: center;
        justify-content: center;
    }
    
    .modal.active {
        display: flex;
    }
    
    .modal-content {
        background: white;
        border-radius: 16px;
        padding: 40px;
        width: 90%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        animation: slideUp 0.3s ease-out;
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    
    .modal-title {
        font-size: 24px;
        font-weight: 600;
        color: #2c3e50;
    }
    
    .close-btn {
        background: #e0e0e0;
        border: none;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .close-btn:hover {
        background: #d0d0d0;
        transform: rotate(90deg);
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
    
    textarea.form-control {
        resize: vertical;
        min-height: 80px;
    }
    
    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 30px;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 12px 30px;
        margin-bottom: 20px;
    }
</style>

<div class="content-area">
    <button class="btn btn-primary btn-add" onclick="openModal('add')">
        <i class="fas fa-plus"></i> Add New Customer
    </button>
    
    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Search Customer..." id="searchInput" value="<?php echo htmlspecialchars($search); ?>">
        <button class="btn btn-primary" onclick="searchCustomer()">
            <i class="fas fa-search"></i> Search
        </button>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SL.</th>
                    <th>Customer ID</th>
                    <th>Customer Name</th>
                    <th>Contact Number</th>
                    <th>Address</th>
                    <th>Doctor's Name</th>
                    <th>Doctor's Address</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sl = 1;
                while ($row = $customers->fetch_assoc()): 
                ?>
                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['contact_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                    <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['doctor_address']); ?></td>
                    <td>
                        <div class="action-btns">
                            <button class="btn-icon btn-edit" onclick='editCustomer(<?php echo json_encode($row); ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-icon btn-delete" onclick="deleteCustomer(<?php echo $row['id']; ?>)">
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

<!-- Add/Edit Modal -->
<div class="modal" id="customerModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title" id="modalTitle">Add Customer</h2>
            <button class="close-btn" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="POST" id="customerForm">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="customerId">
            
            <div class="form-group">
                <label class="form-label">Customer Name :</label>
                <input type="text" name="customer_name" class="form-control" placeholder="Name" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Contact Number :</label>
                <input type="text" name="contact_number" class="form-control" placeholder="Contact Number">
            </div>
            
            <div class="form-group">
                <label class="form-label">Address :</label>
                <textarea name="address" class="form-control" placeholder="Address"></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Doctor's Name :</label>
                <input type="text" name="doctor_name" class="form-control" placeholder="Doctor's Name">
            </div>
            
            <div class="form-group">
                <label class="form-label">Doctor's Address :</label>
                <textarea name="doctor_address" class="form-control" placeholder="Doctor's Address"></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-success" style="flex: 1;">
                    <i class="fas fa-save"></i> Save
                </button>
                <button type="button" class="btn btn-danger" onclick="closeModal()">
                    <i class="fas fa-times"></i> Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(mode) {
    document.getElementById('customerModal').classList.add('active');
    if (mode === 'add') {
        document.getElementById('modalTitle').textContent = 'Add New Customer';
        document.getElementById('formAction').value = 'add';
        document.getElementById('customerForm').reset();
    }
}

function closeModal() {
    document.getElementById('customerModal').classList.remove('active');
}

function editCustomer(customer) {
    openModal('edit');
    document.getElementById('modalTitle').textContent = 'Edit Customer';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('customerId').value = customer.id;
    document.querySelector('[name="customer_name"]').value = customer.customer_name;
    document.querySelector('[name="contact_number"]').value = customer.contact_number;
    document.querySelector('[name="address"]').value = customer.address;
    document.querySelector('[name="doctor_name"]').value = customer.doctor_name;
    document.querySelector('[name="doctor_address"]').value = customer.doctor_address;
}

function deleteCustomer(id) {
    if (confirm('Are you sure you want to delete this customer?')) {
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

function searchCustomer() {
    const search = document.getElementById('searchInput').value;
    window.location.href = `customers.php?search=${encodeURIComponent(search)}`;
}

document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        searchCustomer();
    }
});
</script>

<?php 
$conn->close();
include 'footer.php'; 
?>
