<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
$uid = $_SESSION['user_id'];
$cart = $conn->query("SELECT c.qty,p.id,p.name,p.price,p.discount,p.image FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=$uid");
$total = 0;
?>
<!doctype html>
<html data-theme="<?= $_SESSION['theme'] ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>My Cart – Celebration Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/theme.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
  <h2>My Cart</h2>
  <div id="cartList">
  <?php if ($cart->num_rows === 0): ?>
    <div class="alert alert-info">Cart is empty</div>
  <?php else: ?>
    <div class="row g-3">
    <?php while ($c = $cart->fetch_assoc()):
      $price = $c['price'] * (1 - $c['discount'] / 100);
      $line = $price * $c['qty'];
      $total += $line;
    ?>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <img src="../uploads/products/<?= $c['image'] ?>" class="card-img-top" alt="<?= $c['name'] ?>">
          <div class="card-body">
            <h6><?= htmlspecialchars($c['name']) ?></h6>
            <span class="fw-bold text-danger">₹<?= number_format($price, 2) ?></span>
            <div class="d-flex align-items-center gap-2 mt-2">
              <button class="btn btn-sm btn-outline-secondary qty-btn" data-act="minus" data-id="<?= $c['id'] ?>">-</button>
              <span><?= $c['qty'] ?></span>
              <button class="btn btn-sm btn-outline-secondary qty-btn" data-act="plus" data-id="<?= $c['id'] ?>">+</button>
              <button class="btn btn-sm btn-outline-danger rm-btn" data-id="<?= $c['id'] ?>">Remove</button>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
    </div>
    <div class="text-end mt-4">
      <h4>Total: ₹<?= number_format($total, 2) ?></h4>
      <a href="checkout.php" class="btn btn-primary btn-lg">Proceed to Checkout</a>
    </div>
  <?php endif; ?>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
$(function(){
  $(document).on('click','.qty-btn',function(){
    let id=$(this).data('id'), act=$(this).data('act');
    $.post('../api/cart.php',{action:act,id:id},r=>{ location.reload(); });
  });
  $(document).on('click','.rm-btn',function(){
    let id=$(this).data('id');
    if(confirm('Remove from cart?')) $.post('../api/cart.php',{action:'remove',id:id},r=>{ location.reload(); });
  });
});
</script>
</body>
</html>