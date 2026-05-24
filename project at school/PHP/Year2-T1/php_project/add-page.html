<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
            padding-top: 5px;
            padding-bottom: 5px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .profile-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #dee2e6;
            background-color: #eee;
            margin-bottom: 15px;
        }
        .form-label {
            font-weight: 500;
            color: #495057;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 10px 25px;
            font-weight: 600;
        }
        .table-container {
            margin-top: 40px;
        }
        .status-msg {
            display: none;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                <h3 class="mb-4 text-center">Add New User</h3>
                
                <form id="userForm">
                    <div class="row">
                        <!-- Left side: Photo Upload -->
                        <div class="col-md-4 text-center border-end">
                            <img id="imageDisplay" src="https://via.placeholder.com/150" alt="Profile Preview" class="profile-preview">
                            <div class="mb-3">
                                <label for="profileImage" class="form-label d-block text-start">Profile Photo</label>
                                <input class="form-control form-control-sm" type="file" id="profileImage" accept="image/*">
                            </div>
                        </div>

                        <!-- Right side: Form Fields -->
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="userId" class="form-label">ID</label>
                                    <input type="text" class="form-control" id="userId" placeholder="e.g. 123" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="firstName" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="firstName" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lastName" class="form-label">Lastname</label>
                                    <input type="text" class="form-control" id="lastName" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="age" class="form-label">Old (Age)</label>
                                    <input type="number" class="form-control" id="age" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="birthdate" class="form-label">Birthdate</label>
                                    <input type="date" class="form-control" id="birthdate" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="registerDate" class="form-label">Register Date</label>
                                    <input type="date" class="form-control" id="registerDate" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="yearStudy" class="form-label">Year Study</label>
                                    <select class="form-select" id="yearStudy" required>
                                        <option value="" selected disabled>Choose...</option>
                                        <option value="1">Year 1</option>
                                        <option value="2">Year 2</option>
                                        <option value="3">Year 3</option>
                                        <option value="4">Year 4</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" rows="2" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="reset" class="btn btn-light border me-2">Clear</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>

                <div id="statusMessage" class="alert alert-success status-msg">
                    User data added successfully!
                </div>
            </div>

            <!-- List View -->
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const form = document.getElementById('userForm');
    const imageInput = document.getElementById('profileImage');
    const imageDisplay = document.getElementById('imageDisplay');
    const userTableBody = document.querySelector('#userTable tbody');
    const statusMsg = document.getElementById('statusMessage');

    let currentImageData = "https://via.placeholder.com/150";

    // Image Preview logic
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imageDisplay.src = e.target.result;
                currentImageData = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Form Submission logic
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Get values
        const userData = {
            id: document.getElementById('userId').value,
            name: document.getElementById('firstName').value + ' ' + document.getElementById('lastName').value,
            age: document.getElementById('age').value,
            year: document.getElementById('yearStudy').value,
            photo: currentImageData
        };

        // Remove empty message if it exists
        const emptyRow = document.getElementById('emptyRow');
        if (emptyRow) emptyRow.remove();

        // Create new row
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><img src="${userData.photo}" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;"></td>
            <td>${userData.id}</td>
            <td>${userData.name}</td>
            <td>${userData.age}</td>
            <td>Year ${userData.year}</td>
            <td><button class="btn btn-sm btn-outline-danger" onclick="this.closest('tr').remove()">Delete</button></td>
        `;

        userTableBody.appendChild(row);

        // Feedback
        statusMsg.style.display = 'block';
        setTimeout(() => {
            statusMsg.style.display = 'none';
        }, 3000);

        // Reset form
        form.reset();
        imageDisplay.src = "https://via.placeholder.com/150";
        currentImageData = "https://via.placeholder.com/150";
    });
</script>

</body>
</html>