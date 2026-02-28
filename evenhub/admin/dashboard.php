<?php
require_once '../config.php';
if($_SESSION['role']!=='admin'){ header('Location:../login.php'); exit; }

/* counts */
$totalSales   =$conn->query("SELECT SUM(total_price) as s FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['s'] ?: 0;
$totalOrders  =$conn->query("SELECT COUNT(*) as c FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'];
$totalProducts=$conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$totalUsers   =$conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];

/* today orders */
$todayOrders=$conn->query("SELECT o.*,u.name FROM orders o JOIN users u ON o.user_id=u.id WHERE DATE(o.created_at)=CURDATE() ORDER BY o.id DESC");

/* low stock */
$lowStock=$conn->query("SELECT * FROM products WHERE quantity<5 ORDER BY quantity ASC LIMIT 10");

/* top products (last 30 days) */
$topProds=$conn->query("SELECT p.name,SUM(oi.qty) as sold FROM order_items oi JOIN products p ON oi.product_id=p.id JOIN orders o ON oi.order_id=o.id WHERE o.created_at>=DATE_SUB(CURDATE(),INTERVAL 30 DAY) GROUP BY oi.product_id ORDER BY sold DESC LIMIT 10");

/* top users (last 30 days spend) */
$topUsers=$conn->query("SELECT u.name,SUM(o.total_price) as spent FROM orders o JOIN users u ON o.user_id=u.id WHERE o.created_at>=DATE_SUB(CURDATE(),INTERVAL 30 DAY) GROUP BY o.user_id ORDER BY spent DESC LIMIT 10");
?>
<!doctype html>
<html data-theme="<?= $_SESSION['theme'] ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard – Celebration Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/theme.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include '../header.php'; ?>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse" id="sideNav">
      <div class="position-sticky pt-3">
        <ul class="nav flex-column">
          <li class="nav-item"><a class="nav-link active" href="#overview" data-bs-toggle="pill">Overview</a></li>
          <li class="nav-item"><a class="nav-link" href="#orders" data-bs-toggle="pill">Live Orders</a></li>
          <li class="nav-item"><a class="nav-link" href="#products" data-bs-toggle="pill">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="#users" data-bs-toggle="pill">Users</a></li>
          <li class="nav-item"><a class="nav-link" href="#partners" data-bs-toggle="pill">Partners</a></li>
          <li class="nav-item"><a class="nav-link" href="#reports" data-bs-toggle="pill">Reports</a></li>
          <li class="nav-item"><a class="nav-link" href="#settings" data-bs-toggle="pill">Settings</a></li>
        </ul>
      </div>
    </nav>

    <!-- Main -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="tab-content">
        <!-- ===== OVERVIEW ===== -->
        <div class="tab-pane fade show active" id="overview">
          <div class="row g-3 mb-4">
            <div class="col-md-3"><div class="card text-white bg-primary"><div class="card-body"><h5>₹<?= number_format($totalSales,2) ?></h5><small>Today Sales</small></div></div></div>
            <div class="col-md-3"><div class="card text-white bg-info"><div class="card-body"><h5><?= $totalOrders ?></h5><small>Today Orders</small></div></div></div>
            <div class="col-md-3"><div class="card text-white bg-warning"><div class="card-body"><h5><?= $totalProducts ?></h5><small>Total Products</small></div></div></div>
            <div class="col-md-3"><div class="card text-white bg-success"><div class="card-body"><h5><?= $totalUsers ?></h5><small>Total Users</small></div></div></div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <h6>Top Products (30 days)</h6>
              <table class="table table-sm"><thead><tr><th>Product</th><th>Sold</th></tr></thead><tbody>
              <?php while($p=$topProds->fetch_assoc()): ?>
                <tr><td><?= htmlspecialchars($p['name']) ?></td><td><?= $p['sold'] ?></td></tr>
              <?php endwhile; ?>
              </tbody></table>
            </div>
            <div class="col-md-6">
              <h6>Top Users (30 days spend)</h6>
              <table class="table table-sm"><thead><tr><th>User</th><th>Spent</th></tr></thead><tbody>
              <?php while($u=$topUsers->fetch_assoc()): ?>
                <tr><td><?= htmlspecialchars($u['name']) ?></td><td>₹<?= number_format($u['spent'],2) ?></td></tr>
              <?php endwhile; ?>
              </tbody></table>
            </div>
          </div>

          <div class="mt-4">
            <h6>Low Stock Alert</h6>
            <?php if($lowStock->num_rows===0): ?>
              <div class="alert alert-success">All products well-stocked</div>
            <?php else: ?>
            <table class="table table-sm table-bordered">
              <thead><tr><th>Product</th><th>Stock</th></tr></thead>
              <tbody>
              <?php while($l=$lowStock->fetch_assoc()): ?>
                <tr><td><?= htmlspecialchars($l['name']) ?></td><td><?= $l['quantity'] ?></td></tr>
              <?php endwhile; ?>
              </tbody>
            </table>
            <?php endif; ?>
          </div>
        </div>

        <!-- ===== LIVE ORDERS ===== -->
        <div class="tab-pane fade" id="orders">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Today Orders <span id="orderCount"><?= $totalOrders ?></span></h5>
            <button class="btn btn-sm btn-outline-primary" id="refreshOrders">🔄 Refresh</button>
          </div>
          <div class="table-responsive">
            <table class="table table-sm table-bordered" id="orderTable">
              <thead><tr><th>#</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead>
              <tbody>
              <?php while($o=$todayOrders->fetch_assoc()): ?>
              <tr data-id="<?= $o['id'] ?>">
                <td><?= $o['id'] ?></td>
                <td><?= htmlspecialchars($o['name']) ?></td>
                <td><?= $o['items'] ?></td>
                <td>₹<?= number_format($o['total_price'],2) ?></td>
                <td><?= ucfirst($o['payment_method']) ?></td>
                <td>
                  <select class="form-select form-select-sm status-select">
                    <option value="Processing" <?= $o['status']=='Processing'?'selected':'' ?>>Processing</option>
                    <option value="Shipped" <?= $o['status']=='Shipped'?'selected':'' ?>>Shipped</option>
                    <option value="Delivered" <?= $o['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                    <option value="Cancelled" <?= $o['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
                  </select>
                </td>
                <td><a href="invoice.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary" target="_blank">Invoice</a></td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- ===== PRODUCTS ===== -->
        <div class="tab-pane fade" id="products">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Products</h5>
            <button class="btn btn-primary btn-sm" id="addProdBtn">+ Add Product</button>
          </div>
          <div class="table-responsive">
            <table class="table table-sm table-bordered" id="prodTable">
              <thead><tr><th>ID</th><th>Image</th><th>Name</th><th>Brand</th><th>Price</th><th>Discount</th><th>Stock</th><th>Actions</th></tr></thead>
              <tbody>
              <?php
              $prods=$conn->query("SELECT * FROM products ORDER BY id DESC");
              while($p=$prods->fetch_assoc()): ?>
              <tr data-id="<?= $p['id'] ?>">
                <td><?= $p['id'] ?></td>
                <td><img src="../uploads/products/<?= $p['image'] ?>" height="40"></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['brand']) ?></td>
                <td>₹<?= number_format($p['price'],2) ?></td>
                <td><?= $p['discount'] ?>%</td>
                <td class="<?= $p['quantity']<5?'text-danger':'' ?>"><?= $p['quantity'] ?></td>
                <td>
                  <button class="btn btn-sm btn-outline-secondary edit-prod">Edit</button>
                  <button class="btn btn-sm btn-outline-danger del-prod">Delete</button>
                </td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- ===== USERS ===== -->
        <div class="tab-pane fade" id="users">
          <h5>All Users</h5>
          <div class="table-responsive">
            <table class="table table-sm table-bordered" id="userTable">
              <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Reg Date</th><th>Status</th><th>Action</th></tr></thead>
              <tbody>
              <?php
              $users=$conn->query("SELECT id,name,email,mobile,created_at,is_blocked FROM users WHERE role='user' ORDER BY id DESC");
              while($u=$users->fetch_assoc()): ?>
              <tr data-id="<?= $u['id'] ?>">
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['mobile']) ?></td>
                <td><?= date('d M Y',strtotime($u['created_at'])) ?></td>
                <td class="<?= $u['is_blocked']?'text-danger':'text-success' ?>"><?= $u['is_blocked']?'Blocked':'Active' ?></td>
                <td>
                  <button class="btn btn-sm <?= $u['is_blocked']?'btn-success':'btn-warning' ?> block-btn"><?= $u['is_blocked']?'Unblock':'Block' ?></button>
                </td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- ===== PARTNERS ===== -->
        <div class="tab-pane fade" id="partners">
          <h5>All Partners</h5>
          <div class="table-responsive">
            <table class="table table-sm table-bordered" id="partnerTable">
              <thead><tr><th>ID</th><th>Name</th><th>Type</th><th>Email</th><th>Mobile</th><th>Status</th><th>Action</th></tr></thead>
              <tbody>
              <?php
              $partners=$conn->query("SELECT id,name,extra,email,mobile,is_blocked FROM users WHERE role='partner' ORDER BY id DESC");
              while($p=$partners->fetch_assoc()): ?>
              <tr data-id="<?= $p['id'] ?>">
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['extra']) ?></td>
                <td><?= htmlspecialchars($p['email']) ?></td>
                <td><?= htmlspecialchars($p['mobile']) ?></td>
                <td class="<?= $p['is_blocked']?'text-danger':'text-success' ?>"><?= $p['is_blocked']?'Blocked':'Active' ?></td>
                <td>
                  <button class="btn btn-sm <?= $p['is_blocked']?'btn-success':'btn-warning' ?> block-btn"><?= $p['is_blocked']?'Unblock':'Block' ?></button>
                </td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- ===== REPORTS ===== -->
        <div class="tab-pane fade" id="reports">
          <h5>Sales Reports</h5>
          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label>Range</label>
              <select class="form-select" id="rangeSelect">
                <option value="daily">Daily</option>
                <option value="weekly">Weekly</option>
                <option value="monthly">Monthly</option>
              </select>
            </div>
            <div class="col-md-4">
              <label>&nbsp;</label><br>
              <button class="btn btn-primary" id="loadReportBtn">Load Report</button>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6"><canvas id="salesChart" height="200"></canvas></div>
            <div class="col-md-6"><canvas id="taxChart" height="200"></canvas></div>
          </div>

          <div class="mt-4" id="reportTable"></div>
        </div>

        <!-- ===== SETTINGS ===== -->
        <div class="tab-pane fade" id="settings">
          <h5>Admin Settings</h5>
          <form id="settingsForm">
            <div class="row g-3">
              <div class="col-md-6">
                <label>Default GST (%)</label>
                <input type="number" step="0.01" name="gst" class="form-control" value="<?= getSetting('gst') ?>">
              </div>
              <div class="col-md-6">
                <label>Delivery Charge (₹)</label>
                <input type="number" step="0.01" name="delivery_charge" class="form-control" value="<?= getSetting('delivery_charge') ?>">
              </div>
              <div class="col-md-6">
                <label>Payment Gateway</label>
                <select name="gateway" class="form-select">
                  <option value="razorpay" <?= getSetting('gateway')=='razorpay'?'selected':'' ?>>Razorpay</option>
                  <option value="stripe" <?= getSetting('gateway')=='stripe'?'selected':'' ?>>Stripe</option>
                  <option value="paypal" <?= getSetting('gateway')=='paypal'?'selected':'' ?>>PayPal</option>
                </select>
              </div>
              <div class="col-12"><button class="btn btn-primary">Save Settings</button></div>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/admin_dashboard.js"></script>
</body>
</html>
<?php
function getSetting($key){
  global $conn;
  return $conn->query("SELECT val FROM settings WHERE k='$key'")->fetch_assoc()['val'] ?? '';
}
?>