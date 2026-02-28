<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
$uid = $_SESSION['user_id'];
$orders = $conn->query("SELECT o.*,SUM(oi.qty) as items FROM orders o JOIN order_items oi ON o.id=oi.order_id WHERE o.user_id=$uid GROUP BY o.id ORDER BY o.id DESC");
?>
<!doctype html>
<html data-theme="<?= $_SESSION['theme'] ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>My Orders – Celebration Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/theme.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
  <h2>My Orders</h2>
  <?php if ($orders->num_rows === 0): ?>
    <div class="alert alert-info">No orders yet</div>
  <?php else: ?>
    <div class="row g-3">
    <?php while ($o = $orders->fetch_assoc()): ?>
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="fw-bold">Order #<?= $o['id'] ?></span>
              <span class="badge bg-<?= match($o['status']){'Delivered'=>'success','Shipped'=>'primary','Processing'=>'warning'} ?>"><?= $o['status'] ?></span>
            </div>
            <div class="small">Items: <?= $o['items'] ?></div>
            <div class="small">Total: ₹<?= number_format($o['total_price'], 2) ?></div>
            <div class="small">Date: <?= date('d M Y', strtotime($o['created_at'])) ?></div>
            <div class="mt-2 d-flex gap-2">
              <a href="invoice.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary" target="_blank">Invoice</a>
              <a href="track.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-secondary">Track</a>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
    </div>
  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>