<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kidsgoals - Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Tahoma', sans-serif; }
        
        /* Sidebar Styling (Matches image_897aca.png) */
        .sidebar { width: 200px; min-height: 100vh; background: #2c2c2c; color: #fff; position: fixed; }
        .sidebar .nav-link { color: #b1b1b1; padding: 12px 15px; border-bottom: 1px solid #3d3d3d; font-size: 0.85rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #1a1a1a; }
        .sidebar .nav-link i { margin-right: 10px; }

        /* Main Content */
        .main-content { margin-left: 200px; }
        
        /* Top Navbar Admin */
        .top-bar { background: #fff; padding: 10px 20px; text-align: right; border-bottom: 1px solid #ddd; }

        /* Card Styling */
        .content-wrapper { padding: 25px; }
        .card-custom { border: 1px solid #337ab7; border-radius: 4px; background: #fff; overflow: hidden; }
        .card-header-blue { 
            background-color: #4a90e2; 
            color: white; 
            padding: 10px 15px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
        }

        /* Search Dropdown Simulation (Matches image_897709.png) */
        .search-container { position: relative; }
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ccc;
            z-index: 1000;
            max-height: 300px;
            overflow-y: auto;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .search-results li { padding: 8px 12px; border-bottom: 1px solid #eee; font-size: 0.9rem; cursor: pointer; }
        .search-results li:hover { background-color: #f1f1f1; }

        /* Buttons matching image_897aca.png */
        .btn-orange { background-color: #f0ad4e; color: white; border: none; }
        .btn-orange:hover { background-color: #ec971f; color: white; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="p-3 fs-6 border-bottom border-secondary"><i class="bi bi-house-door-fill"></i> Kidsgoals</div>
        <nav class="nav flex-column">
            <a class="nav-link" href="#"><i class="bi bi-image"></i> ภาพรวม</a>
            <a class="nav-link" href="#"><i class="bi bi-people-fill"></i> นักเรียน</a>
            <a class="nav-link" href="#"><i class="bi bi-list-ul"></i> คอร์ส</a>
            <a class="nav-link active" href="#"><i class="bi bi-check2-square"></i> ลงทะเบียน</a>
            <a class="nav-link" href="#"><i class="bi bi-currency-dollar"></i> ชำระเงิน</a>
            <a class="nav-link" href="#"><i class="bi bi-person-badge"></i> พนักงาน</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar small text-muted">
            <i class="bi bi-person-fill"></i> admin <i class="bi bi-caret-down-fill"></i>
        </div>

        <div class="content-wrapper">
            <div class="card card-custom shadow-sm">
                <div class="card-header-blue">
                    <div class="small fw-bold"><i class="bi bi-person-plus-fill me-2"></i>เพิ่มนักเรียน</div>
                    <button class="btn btn-orange btn-sm shadow-sm" onclick="history.back()">
                        <i class="bi bi-reply-fill"></i> กลับ
                    </button>
                </div>

                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <div class="search-container mb-3">
                                <input type="text" class="form-control" value="57" placeholder="ค้นหารหัสหรือชื่อนักเรียน">
                                <ul class="search-results">
                                    <li>57012 / เพลิน / ด.ญ.พิชญ์ชา ทิพย์ทามูล</li>
                                    <li>57013 / แอร์ไอซ์ / ด.ญ.ณิชกมล ทับสุพรรณ</li>
                                    <li>57014 / ชะเอม / ด.ญ.ปิรมน เวียงแก้ว</li>
                                    <li>57015 / แพร / ด.ญ.ภัทรภมล บุญญฤทธิวงษ์</li>
                                    <li>57016 / นน / ด.ญ.ภัทรนร ทวากิจนท์</li>
                                    <li>57016 / น้ำ / ด.ญ.สุริวิภา เผือกจำนงค์</li>
                                    <li>57019 / พราว / ด.ญ.วิกาดา ภานุทัตนาทร</li>
                                    <li>57023 / ออกัส / ด.ช.ปฐมะ คลอวุฒิวัฒน์</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label small text-muted">หมายเหตุ</label>
                            <textarea class="form-control" rows="8"></textarea>
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button class="btn btn-success px-4 me-2">
                                <i class="bi bi-check-circle"></i> ตกลง
                            </button>
                            <button class="btn btn-orange px-4">
                                <i class="bi bi-pencil-square"></i> แก้ไข
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4 shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-2">
                    <div class="small text-muted fw-bold"><i class="bi bi-wallet2 me-2"></i>ประวัติการชำระเงิน</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0 text-center small">
                        <thead class="table-light">
                            <tr>
                                <th>ปี</th>
                                <th>ชื่อ</th>
                                <th>วันที่เรียน</th>
                                <th>ราคา</th>
                                <th>ส่วนลด</th>
                                <th>จ่ายแล้ว</th>
                                <th>คงเหลือ</th>
                                <th>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>57</td>
                                <td>ตะลุยโจทย์ 5</td>
                                <td>เสาร์-อาทิตย์</td>
                                <td>7000</td>
                                <td>0</td>
                                <td class="text-primary">76</td>
                                <td class="text-danger fw-bold">6924</td>
                                <td>
                                    <button class="btn btn-info btn-sm text-white py-0"><i class="bi bi-search"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>