<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการซื้อมูลคอร์สเรียน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
            font-family: 'Sarabun', sans-serif;
        }
        .main-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .title-section {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .title-section h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #2c3e50;
        }
        .title-section p {
            font-size: 16px;
            color: #555;
            line-height: 1.6;
            margin-bottom: 0;
        }
        .table-container {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .table {
            margin-bottom: 0;
        }
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: #2c3e50;
            padding: 12px;
        }
        .table tbody td {
            padding: 15px 12px;
            vertical-align: middle;
        }
        .btn-payment {
            background-color: #17a2b8;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-payment:hover {
            background-color: #138496;
            color: white;
        }
        .btn-edit {
            background-color: #ffc107;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-edit:hover {
            background-color: #e0a800;
            color: white;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-delete:hover {
            background-color: #c82333;
            color: white;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        .highlight-arrow {
            position: relative;
        }
        .highlight-arrow::before {
            content: '';
            position: absolute;
            top: -30px;
            right: -10px;
            width: 0;
            height: 0;
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            border-top: 30px solid #dc3545;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Title Section -->
       

        <!-- Table Section -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ปี ≡</th>
                            <th>ชื่อ ≡</th>
                            <th>ห้อง ≡</th>
                            <th>ช่วงเวลา ≡</th>
                            <th>ปกเรียน/ห้อง ≡</th>
                            <th class="highlight-arrow">จัดการ ≡</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>57</td>
                            <td>คอมโปรแฮมี</td>
                            <td>คอมปิเตอร์และอัพเดท</td>
                            <td>ค่าย</td>
                            <td>20</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-payment btn-sm">
                                        <i class="bi bi-credit-card"></i> รายละเอียด
                                    </button>
                                    <button class="btn btn-edit btn-sm">
                                        <i class="bi bi-pencil"></i> แก้ไข
                                    </button>
                                    <button class="btn btn-delete btn-sm">
                                        <i class="bi bi-trash"></i> ลบ
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>57</td>
                            <td>คอมโปรแฮมี</td>
                            <td>คอมปีด</td>
                            <td>เช้า</td>
                            <td>20</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-payment btn-sm">
                                        <i class="bi bi-credit-card"></i> รายละเอียด
                                    </button>
                                    <button class="btn btn-edit btn-sm">
                                        <i class="bi bi-pencil"></i> แก้ไข
                                    </button>
                                    <button class="btn btn-delete btn-sm">
                                        <i class="bi bi-trash"></i> ลบ
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>57</td>
                            <td>คอมโปรแฮมีล่างคอมปีด</td>
                            <td>คอมปีด</td>
                            <td>8:30-10:30</td>
                            <td>20</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-payment btn-sm">
                                        <i class="bi bi-credit-card"></i> รายละเอียด
                                    </button>
                                    <button class="btn btn-edit btn-sm">
                                        <i class="bi bi-pencil"></i> แก้ไข
                                    </button>
                                    <button class="btn btn-delete btn-sm">
                                        <i class="bi bi-trash"></i> ลบ
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>57</td>
                            <td>intensiveประถมธันเธ่อ2</td>
                            <td>คอมปิเตอร์และสัญมี</td>
                            <td>บ่าย</td>
                            <td>20</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-payment btn-sm">
                                        <i class="bi bi-credit-card"></i> รายละเอียด
                                    </button>
                                    <button class="btn btn-edit btn-sm">
                                        <i class="bi bi-pencil"></i> แก้ไข
                                    </button>
                                    <button class="btn btn-delete btn-sm">
                                        <i class="bi bi-trash"></i> ลบ
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>