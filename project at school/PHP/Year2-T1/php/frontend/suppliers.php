<?php include 'header.php'; 

$conn = getConnection();

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $stmt = $conn->prepare("INSERT INTO suppliers (supplier_name, email, contact_number, address) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $_POST['supplier_name'], $_POST['email'], $_POST['contact_number'], $_POST['address']);
            $stmt->execute();
            $stmt->close();
        } elseif ($_POST['action'] == 'edit') {
            $stmt = $conn->prepare("UPDATE suppliers SET supplier_name=?, email=?, contact_number=?, address=? WHERE id=?");
            $stmt->bind_param("ssssi", $_POST['supplier_name'], $_POST['email'], $_POST['contact_number'], $_POST['address'], $_POST['id']);
            $stmt->execute();
            $stmt->close();
        } elseif ($_POST['action'] == 'delete') {
            $stmt = $conn->prepare("DELETE FROM suppliers WHERE id=?");
            $stmt->bind_param("i", $_POST['id']);
            $stmt->execute();
            $stmt->close();
        }
        header("Location: suppliers.php");
        exit();
    }
}

$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY id DESC");
?>

<div class="top-bar">
    <div class="page-title">
        <i class="fas fa-truck"></i>
        <div>
            <h1>Manage Supplier</h1>
            <p class="page-subtitle">Manage Existing Supplier</p>
        </div>
    </div>
    <button class="settings-btn"><i class="fas fa-cog"></i></button>
</div>

<style>
    .table-container { overflow-x: auto; margin-top: 20px; }
    table { width: 100%; border-collapse: collapse; background: white; }
    thead { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    th { padding: 15px; text-align: left; font-weight: 600; font-size: 13px; }
    tbody tr { border-bottom: 1px solid #f0f0f0; transition: all 0.3s; }
    tbody tr:hover { background: #f8f9fa; }
    td { padding: 15px; font-size: 14px; color: #2c3e50; }
    .btn-icon { width: 35px; height: 35px; border-radius: 8px; border: none; cursor: pointer; color: white; transition: all 0.3s; }
    .btn-edit { background: #3498db; }
    .btn-delete { background: #e74c3c; }
    .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center; }
    .modal.active { display: flex; }
    .modal-content { background: white; border-radius: 16px; padding: 40px; width: 90%; max-width: 600px; }
    .form-control { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-family: 'Poppins', sans-serif; }
</style>

<div class="content-area">
    <button class="btn btn-primary" onclick="openModal('add')" style="margin-bottom: 20px;">
        <i class="fas fa-plus"></i> Add New Supplier
    </button>
    
    <div class="table-container">
        <table>
            <thead>
                <tr><th>SL.</th><th>Supplier Name</th><th>Email</th><th>Contact Number</th><th>Address</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php $sl = 1; while ($row = $suppliers->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><?php echo htmlspecialchars($row['supplier_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['contact_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                    <td>
                        <button class="btn-icon btn-edit" onclick='editSupplier(<?php echo json_encode($row); ?>)'><i class="fas fa-edit"></i></button>
                        <button class="btn-icon btn-delete" onclick="deleteSupplier(<?php echo $row['id']; ?>)"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal" id="supplierModal">
    <div class="modal-content">
        <h2 id="modalTitle">Add Supplier</h2>
        <form method="POST" id="supplierForm">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="supplierId">
            <div style="margin-bottom: 15px;"><label>Supplier Name:</label><input type="text" name="supplier_name" class="form-control" required></div>
            <div style="margin-bottom: 15px;"><label>Email:</label><input type="email" name="email" class="form-control"></div>
            <div style="margin-bottom: 15px;"><label>Contact:</label><input type="text" name="contact_number" class="form-control"></div>
            <div style="margin-bottom: 15px;"><label>Address:</label><textarea name="address" class="form-control" rows="3"></textarea></div>
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success" style="flex: 1;">Save</button>
                <button type="button" class="btn btn-danger" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(mode) {
    document.getElementById('supplierModal').classList.add('active');
    if (mode === 'add') {
        document.getElementById('modalTitle').textContent = 'Add New Supplier';
        document.getElementById('formAction').value = 'add';
        document.getElementById('supplierForm').reset();
    }
}
function closeModal() { document.getElementById('supplierModal').classList.remove('active'); }
function editSupplier(supplier) {
    openModal('edit');
    document.getElementById('modalTitle').textContent = 'Edit Supplier';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('supplierId').value = supplier.id;
    document.querySelector('[name="supplier_name"]').value = supplier.supplier_name;
    document.querySelector('[name="email"]').value = supplier.email;
    document.querySelector('[name="contact_number"]').value = supplier.contact_number;
    document.querySelector('[name="address"]').value = supplier.address;
}
function deleteSupplier(id) {
    if (confirm('Delete this supplier?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = '<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="'+id+'">';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php $conn->close(); include 'footer.php'; ?>
