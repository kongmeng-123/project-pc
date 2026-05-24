<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background-color: white;
            border-bottom: 1px solid #dee2e6;
            padding: 1rem 2rem;
        }

        .refresh-btn {
            color: #0dcaf0;
            cursor: pointer;
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }
        .refresh-btn:hover {
            transform: rotate(90deg);
        }

        /* Status Cards Styling */
        .stat-card {
            color: white;
            border-radius: 4px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .stat-card .icon-box {
            font-size: 2.5rem;
            opacity: 0.8;
            border-right: 1px solid rgba(255,255,255,0.3);
            padding-right: 15px;
            margin-right: 15px;
        }

        .stat-card .text-content {
            flex-grow: 1;
        }

        .stat-card .label {
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .stat-card .value {
            font-size: 2.2rem;
            font-weight: bold;
            line-height: 1;
        }

        /* Specific Colors from Image */
        .bg-order { background-color: #00add8; }
        .bg-designing { background-color: #dd4b39; }
        .bg-cutting { background-color: #444444; }
        .bg-printing { background-color: #f39c12; }
        .bg-postcut { background-color: #6c757d; }
        .bg-finishing { background-color: #00a65a; } /* Note: Using green-teal from image */
        .bg-completed { background-color: #605ca8; }
        .bg-delivered { background-color: #28a745; }

        /* Table Styling */
        .card {
            border: none;
            border-top: 3px solid #dee2e6;
            border-radius: 3px;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        
        .table thead th {
            font-size: 0.85rem;
            font-weight: 600;
            color: #666;
            border-bottom: 1px solid #eee;
        }
        
        .table td {
            font-size: 0.85rem;
            vertical-align: middle;
            color: #444;
        }

        .status-pending { color: #00add8; font-weight: bold; }
        .status-suspended { color: #dd4b39; font-weight: bold; }
        .status-accepted { color: #00a65a; font-weight: bold; }
        .days-left-alert { color: #dd4b39; font-weight: bold; }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1 text-secondary text-uppercase" style="font-size: 1rem; letter-spacing: 1px;">Dashboard</span>
            <i class="fa-solid fa-arrows-rotate refresh-btn"></i>
        </div>
    </nav>

    <div class="container-fluid px-4">
        
        <!-- Top Row Status Cards -->
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card bg-order">
                    <div class="icon-box"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="text-content">
                        <div class="value">6</div>
                        <div class="label">Order</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card bg-designing">
                    <div class="icon-box"><i class="fa-solid fa-pen-nib"></i></div>
                    <div class="text-content">
                        <div class="value">10</div>
                        <div class="label">Designing</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card bg-cutting">
                    <div class="icon-box"><i class="fa-solid fa-scissors"></i></div>
                    <div class="text-content">
                        <div class="value">100</div>
                        <div class="label">Cutting</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card bg-printing">
                    <div class="icon-box"><i class="fa-solid fa-print"></i></div>
                    <div class="text-content">
                        <div class="value">1</div>
                        <div class="label">Printing</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Row Status Cards -->
  

        <!-- Tables Row -->
        <div class="row mt-4">
            <!-- High Priority Orders -->
            <div class="col-lg-7">
                <div class="card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 text-secondary">High Priority Orders</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Order Number</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Deadline</th>
                                        <th>Days Left</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>TXN92FA5DF23</td>
                                        <td>Anna K.</td>
                                        <td>Marketing</td>
                                        <td>2019-12-09</td>
                                        <td class="days-left-alert">1</td>
                                        <td class="status-pending">Pending</td>
                                    </tr>
                                    <tr>
                                        <td>TXN92FA5DF23</td>
                                        <td>Bethany D.</td>
                                        <td>Sales</td>
                                        <td>2019-12-09</td>
                                        <td>6</td>
                                        <td class="status-pending">Pending</td>
                                    </tr>
                                    <tr>
                                        <td>TXN92FA5DF23</td>
                                        <td>Luke C.</td>
                                        <td>Development</td>
                                        <td>2019-12-09</td>
                                        <td>0</td>
                                        <td class="status-pending">Pending</td>
                                    </tr>
                                    <tr>
                                        <td>TXN92FA5DF23</td>
                                        <td>Stephen G.</td>
                                        <td>Sales</td>
                                        <td>2019-12-09</td>
                                        <td>10</td>
                                        <td class="status-suspended">Suspended</td>
                                    </tr>
                                    <tr>
                                        <td>TXN92FA5DF23</td>
                                        <td>Tyler M.</td>
                                        <td>Design</td>
                                        <td>2019-12-09</td>
                                        <td class="days-left-alert">1</td>
                                        <td class="status-accepted">Accepted</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recently Completed Orders -->
            <div class="col-lg-5">
                <div class="card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 text-secondary">Recently Completed Orders</h6>
                        <i class="fa-solid fa-arrows-rotate refresh-btn" style="font-size: 0.9rem;"></i>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Order Number</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>TXN92FA5DF23</td>
                                        <td>Anna K.</td>
                                        <td>Marketing</td>
                                        <td class="text-muted">10:00:00</td>
                                    </tr>
                                    <tr>
                                        <td>TXN92FA5DF23</td>
                                        <td>Bethany D.</td>
                                        <td>Sales</td>
                                        <td class="text-muted">10:00:00</td>
                                    </tr>
                                    <tr>
                                        <td>TXN92FA5DF23</td>
                                        <td>Luke C.</td>
                                        <td>Development</td>
                                        <td class="text-muted">10:00:00</td>
                                    </tr>
                                    <tr>
                                        <td>TXN92FA5DF23</td>
                                        <td>Stephen G.</td>
                                        <td>Sales</td>
                                        <td class="text-muted">10:00:00</td>
                                    </tr>
                                    <tr>
                                        <td>TXN92FA5DF23</td>
                                        <td>Tyler M.</td>
                                        <td>Design</td>
                                        <td class="text-muted">10:00:00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>