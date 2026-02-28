<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
$uid = $_SESSION['user_id'];
$addresses = $conn->query("SELECT * FROM addresses WHERE user_id=$uid ORDER BY is_default DESC");
$cart = $conn->query("SELECT c.qty,p.name,p.price,p.discount FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=$uid");
$total = 0;
while ($c = $cart->fetch_assoc()) $total += $c['qty'] * $c['price'] * (1 - $c['discount'] / 100);
$delivery = (float)$conn->query("SELECT val FROM settings WHERE k='delivery_charge'")->fetch_assoc()['val'];
$gst = (float)$conn->query("SELECT val FROM settings WHERE k='gst'")->fetch_assoc()['val'];
$tax = $total * $gst / 100;
$grand = $total + $delivery + $tax;
?>
<!doctype html>
<html data-theme="<?= $_SESSION['theme'] ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Checkout – Celebration Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/theme.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
  <h2>Checkout</h2>
  <form id="checkoutForm">
    <!-- Address -->
    <div class="mb-4">
      <h5>Delivery Address</h5>
      <?php if ($addresses->num_rows === 0): ?>
        <div class="alert alert-warning">No address saved. <a href="../user_dashboard.php#addresses">Add address first</a></div>
      <?php else: ?>
        <select name="address_id" class="form-select" required>
          <?php while ($a = $addresses->fetch_assoc()): ?>
            <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['fullname']) ?> - <?= htmlspecialchars($a['address']) ?>, <?= $a['city'] ?></option>
          <?php endwhile; ?>
        </select>
      <?php endif; ?>
    </div>

    <!-- Payment Method -->
    <div class="mb-4">
      <h5>Payment Method</h5>
      <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="cod" checked><label class="form-check-label">Cash on Delivery</label></div>
      <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="razorpay"><label class="form-check-label">Razorpay</label></div>
    </div>

    <!-- Order Summary -->
    <div class="mb-4">
      <h5>Order Summary</h5>
      <table class="table table-sm">
        <tr><td>Subtotal</td><td class="text-end">₹<?= number_format($total, 2) ?></td></tr>
        <tr><td>Delivery</td><td class="text-end">₹<?= number_format($delivery, 2) ?></td></tr>
        <tr><td>GST (<?= $gst ?>%)</td><td class="text-end">₹<?= number_format($tax, 2) ?></td></tr>
        <tr class="fw-bold"><td>Grand Total</td><td class="text-end">₹<?= number_format($grand, 2) ?></td></tr>
      </table>
    </div>

    <button class="btn btn-primary btn-lg w-100" type="submit">Place Order</button>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
<script>
$('#checkoutForm').on('submit', function(e){
  e.preventDefault();
  $.post('../api/checkout.php', $(this).serialize(), r=>{
    if(r.ok) location.href='orders.php?success=1';
    else alert(r.msg);
  },'json');
});
</script>
</body>
</html>