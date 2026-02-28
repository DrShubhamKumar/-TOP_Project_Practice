<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}
include '../config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Celebration Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #2c3e50;
        }
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 15px 20px;
            border-bottom: 1px solid #34495e;
        }
        .sidebar .nav-link:hover {
            background: #34495e;
            color: #3498db;
        }
        .main-content {
            background: #ecf0f1;
        }
        .stat-card {
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-3 text-center text-white border-bottom">
                    <h5><i class="fas fa-crown me-2"></i>Admin Panel</h5>
                    <small>Celebration Hub</small>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a class="nav-link" href="products.php">
                        <i class="fas fa-box me-2"></i>Products
                    </a>
                    <a class="nav-link" href="orders.php">
                        <i class="fas fa-shopping-cart me-2"></i>Orders
                    </a>
                    <a class="nav-link" href="users.php">
                        <i class="fas fa-users me-2"></i>Users
                    </a>
                    <a class="nav-link" href="partners.php">
                        <i class="fas fa-handshake me-2"></i>Partners
                    </a>
                    <a class="nav-link" href="reports.php">
                        <i class="fas fa-chart-bar me-2"></i>Reports
                    </a>
                    <a class="nav-link" href="settings.php">
                        <i class="fas fa-cog me-2"></i>Settings
                    </a>
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content p-0">
                <!-- Top Bar -->
                <nav class="navbar navbar-light bg-white shadow-sm">
                    <div class="container-fluid">
                        <span class="navbar-brand">Welcome, <?php echo $_SESSION['admin_name']; ?>!</span>
                        <div class="d-flex">
                            <span class="badge bg-primary me-3">Role: <?php echo $_SESSION['admin_role']; ?></span>
                            <small class="text-muted"><?php echo date('Y-m-d H:i:s'); ?></small>
                        </div>
                    </div>
                </nav>

                <!-- Dashboard Stats -->
                <div class="container-fluid mt-4">
                    <div class="row g-4">
                        <!-- Total Orders -->
                        <div class="col-md-3">
                            <div class="card stat-card border-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-primary">Total Orders</h5>
                                            <h2 class="text-primary">156</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                                        </div>
                                    </div>
                                    <p class="card-text"><small class="text-muted">Live orders tracking</small></p>
                                </div>
                            </div>
                        </div>

                        <!-- Total Products -->
                        <div class="col-md-3">
                            <div class="card stat-card border-success">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-success">Products</h5>
                                            <h2 class="text-success">89</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-box fa-2x text-success"></i>
                                        </div>
                                    </div>
                                    <p class="card-text"><small class="text-muted">In stock products</small></p>
                                </div>
                            </div>
                        </div>

                        <!-- Total Users -->
                        <div class="col-md-3">
                            <div class="card stat-card border-info">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-info">Users</h5>
                                            <h2 class="text-info">542</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-users fa-2x text-info"></i>
                                        </div>
                                    </div>
                                    <p class="card-text"><small class="text-muted">Registered users</small></p>
                                </div>
                            </div>
                        </div>

                        <!-- Revenue -->
                        <div class="col-md-3">
                            <div class="card stat-card border-warning">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-warning">Revenue</h5>
                                            <h2 class="text-warning">₹2.5L</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-rupee-sign fa-2x text-warning"></i>
                                        </div>
                                    </div>
                                    <p class="card-text"><small class="text-muted">This month</small></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders Table -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-white">
                                    <h5 class="card-title mb-0"><i class="fas fa-clock me-2"></i>Recent Orders</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Order ID</th>
                                                    <th>Customer</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>ORD001</td>
                                                    <td>John Doe</td>
                                                    <td>₹1,999</td>
                                                    <td><span class="badge bg-success">Delivered</span></td>
                                                    <td>2024-01-15</td>
                                                    <td><button class="btn btn-sm btn-primary">View</button></td>
                                                </tr>
                                                <tr>
                                                    <td>ORD002</td>
                                                    <td>Jane Smith</td>
                                                    <td>₹2,499</td>
                                                    <td><span class="badge bg-warning">Processing</span></td>
                                                    <td>2024-01-15</td>
                                                    <td><button class="btn btn-sm btn-primary">View</button></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
