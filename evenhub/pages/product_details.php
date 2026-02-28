<?php
require_once '../config.php';
$id = (int)($_GET['id'] ?? 0);
$prod = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if (!$prod) { die('Product not found'); }
$price = $prod['price'] * (1 - $prod['discount'] / 100);
?>
<!doctype html>
<html data-theme="<?= $_SESSION['theme'] ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($prod['name']) ?> – Celebration Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/theme.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
  <div class="row g-4">
    <div class="col-md-6">
      <img src="../uploads/products/<?= $prod['image'] ?>" class="img-fluid rounded" alt="<?= $prod['name'] ?>">
    </div>
    <div class="col-md-6">
      <h2><?= htmlspecialchars($prod['name']) ?></h2>
      <p class="text-muted">Brand: <?= htmlspecialchars($prod['brand']) ?></p>
      <p class="lead">
        <span class="fw-bold text-danger">₹<?= number_format($price, 2) ?></span>
        <small class="text-decoration-line-through text-muted">₹<?= number_format($prod['price'], 2) ?></small>
        <span class="badge bg-warning"><?= $prod['discount'] ?>% OFF</span>
      </p>
      <p><?= nl2br(htmlspecialchars($prod['description'])) ?></p>
      <p><small>Delivery: ₹<?= $prod['delivery_charge'] ?></small></p>
      <p><small>EMI: <?= $prod['emi_available'] ? 'Available' : 'Not Available' ?></small></p>
      <div class="d-flex gap-2">
        <button class="btn btn-primary btn-lg" id="buyNowBtn" data-id="<?= $prod['id'] ?>">Buy Now</button>
        <button class="btn btn-outline-warning btn-lg" id="addCartBtn" data-id="<?= $prod['id'] ?>">Add to Cart</button>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
document.getElementById('addCartBtn').addEventListener('click', function(){
  fetch('../api/cart.php?action=add&id='+this.dataset.id)
    .then(r=>r.json()).then(d=> alert(d.msg));
});
document.getElementById('buyNowBtn').addEventListener('click', function(){
  fetch('../api/cart.php?action=add&id='+this.dataset.id)
    .then(r=>r.json()).then(d=>{
      if(d.ok) location.href='../pages/cart.php';
    });
});
</script>
</body>
</html>