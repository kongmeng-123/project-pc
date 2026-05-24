<?php 
include 'header.php';

$conn = getConnection();

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $stmt = $conn->prepare("DELETE FROM medicines WHERE id=?");
    $stmt->bind_param("i", $_POST['id']);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_medicine.php");
    exit();
}

// Handle Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $stmt = $conn->prepare("UPDATE medicines SET medicine_name=?, generic_name=?, packing=?, supplier_id=? WHERE id=?");
    $stmt->bind_param("sssii", $_POST['medicine_name'], $_POST['generic_name'], $_POST['packing'], $_POST['supplier_id'], $_POST['id']);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_medicine.php");
    exit();
}

// Get search parameters
$search_medicine = $_GET['search_medicine'] ?? '';
$search_generic = $_GET['search_generic'] ?? '';
$search_supplier = $_GET['search_supplier'] ?? '';

$query = "SELECT m.*, s.supplier_name FROM medicines m LEFT JOIN suppliers s ON m.supplier_id = s.id WHERE 1=1";
$params = [];
$types = '';

if ($search_medicine) {
    $query .= " AND m.medicine_name LIKE ?";
    $params[] = "%$search_medicine%";
    $types .= 's';
}
if ($search_generic) {
    $query .= " AND m.generic_name LIKE ?";
    $params[] = "%$search_generic%";
    $types .= 's';
}
if ($search_supplier) {
    $query .= " AND s.supplier_name LIKE ?";
    $params[] = "%$search_supplier%";
    $types .= 's';
}

$query .= " ORDER BY m.id DESC";

if ($params) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $medicines = $stmt->get_result();
} else {
    $medicines = $conn->query($query);
}

// Get suppliers for edit modal
$suppliers = $conn->query("SELECT id, supplier_name FROM suppliers ORDER BY supplier_name");
$supplier_list = [];
while($s = $suppliers->fetch_assoc()) {
    $supplier_list[] = $s;
}
?>

<div class="top-bar">
    <div class="page-title">
        <i class="fas fa-pills"></i>
        <div>
            <h1>Manage Medicines</h1>
            <p class="page-subtitle">Manage Existing Medicine</p>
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
    }
    
    .form-control:focus {
        outline: none;
        border-color: #3498db;
    }
</style>

<div class="content-area">
    <div class="search-bar">
        <label style="font-weight: 600; color: #2c3e50;">Search :</label>
        <input type="text" class="search-input" placeholder="By Medicine Name" id="searchMedicine" value="<?php echo htmlspecialchars($search_medicine); ?>">
        <input type="text" class="search-input" placeholder="By Generic Name" id="searchGeneric" value="<?php echo htmlspecialchars($search_generic); ?>">
        <input type="text" class="search-input" placeholder="By Supplier Name" id="searchSupplier" value="<?php echo htmlspecialchars($search_supplier); ?>">
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SL.</th>
                    <th>Medicine Name</th>
                    <th>Packing</th>
                    <th>Generic Name</th>
                    <th>Supplier</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sl = 1;
                while ($row = $medicines->fetch_assoc()): 
                ?>
                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><?php echo htmlspecialchars($row['medicine_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['packing']); ?></td>
                    <td><?php echo htmlspecialchars($row['generic_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['supplier_name'] ?? 'N/A'); ?></td>
                    <td>
                        <div class="action-btns">
                            <button class="btn-icon btn-edit" onclick='editMedicine(<?php echo json_encode($row); ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-icon btn-delete" onclick="deleteMedicine(<?php echo $row['id']; ?>)">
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

<!-- Edit Modal -->
<div class="modal" id="editModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Edit Medicine</h2>
            <button class="close-btn" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="POST" id="editForm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="medicineId">
            
            <div class="form-group">
                <label class="form-label">Medicine Name :</label>
                <input type="text" name="medicine_name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Generic Name :</label>
                <input type="text" name="generic_name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Packing :</label>
                <input type="text" name="packing" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Supplier :</label>
                <select name="supplier_id" class="form-control" required>
                    <?php foreach($supplier_list as $supplier): ?>
                        <option value="<?php echo $supplier['id']; ?>">
                            <?php echo htmlspecialchars($supplier['supplier_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 30px;">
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
const supplierList = <?php echo json_encode($supplier_list); ?>;

function editMedicine(medicine) {
    document.getElementById('editModal').classList.add('active');
    document.getElementById('medicineId').value = medicine.id;
    document.querySelector('[name="medicine_name"]').value = medicine.medicine_name;
    document.querySelector('[name="generic_name"]').value = medicine.generic_name;
    document.querySelector('[name="packing"]').value = medicine.packing;
    document.querySelector('[name="supplier_id"]').value = medicine.supplier_id;
}

function closeModal() {
    document.getElementById('editModal').classList.remove('active');
}

function deleteMedicine(id) {
    if (confirm('Are you sure you want to delete this medicine?')) {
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

// Search functionality
document.querySelectorAll('.search-input').forEach(input => {
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const medicine = document.getElementById('searchMedicine').value;
            const generic = document.getElementById('searchGeneric').value;
            const supplier = document.getElementById('searchSupplier').value;
            
            const params = new URLSearchParams();
            if (medicine) params.append('search_medicine', medicine);
            if (generic) params.append('search_generic', generic);
            if (supplier) params.append('search_supplier', supplier);
            
            window.location.href = 'manage_medicine.php?' + params.toString();
        }
    });
});
</script>

<?php 
$conn->close();
include 'footer.php'; 
?>
