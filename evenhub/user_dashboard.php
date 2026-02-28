<?php
require_once 'config.php';
if(!isset($_SESSION['user_id'])){ header('Location:login.php'); exit; }

/* fetch user full data */
$stmt=$conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param('i',$_SESSION['user_id']);
$stmt->execute(); $user=$stmt->get_result()->fetch_assoc();

/* fetch orders */
$orders=$conn->query("SELECT o.*,SUM(oi.qty) as items FROM orders o JOIN order_items oi ON o.id=oi.order_id WHERE o.user_id={$user['id']} GROUP BY o.id ORDER BY o.id DESC");

/* fetch cart */
$cart=$conn->query("SELECT c.qty,p.name,p.price,p.discount,p.image,c.product_id FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id={$user['id']}");

/* fetch addresses */
$addresses=$conn->query("SELECT * FROM addresses WHERE user_id={$user['id']} ORDER BY is_default DESC,id DESC");

/* fetch payments */
$payments=$conn->query("SELECT * FROM payments WHERE user_id={$user['id']} ORDER BY id DESC");

/* profile photo path */
$pp=$user['profile_pic'] ? 'uploads/profiles/'.$user['profile_pic'] : 'assets/images/avatar.png';
?>
<!doctype html>
<html data-theme="<?= $_SESSION['theme'] ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>My Account – Celebration Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/theme.css">
  <style>
    .profile-img{width:120px;height:120px;object-fit:cover;border-radius:50%}
    .badge-delivered{background:#28a745}.badge-shipped{background:#ffc107}.badge-processing{background:#17a2b8}
    @media(max-width:767px){.d-mobile-block{display:block!important}.d-desktop-none{display:none!important}}
  </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container py-4">
  <h2 class="mb-4">Hello, <?= htmlspecialchars($user['name']) ?></h2>

  <!-- Desktop Tabs -->
  <ul class="nav nav-pills d-none d-md-flex" id="dashTab">
    <li class="nav-item"><a href="#profile" class="nav-link active" data-bs-toggle="pill">Profile</a></li>
    <li class="nav-item"><a href="#orders" class="nav-link" data-bs-toggle="pill">Orders</a></li>
    <li class="nav-item"><a href="#cart" class="nav-link" data-bs-toggle="pill">Cart</a></li>
    <li class="nav-item"><a href="#payments" class="nav-link" data-bs-toggle="pill">Payments</a></li>
    <li class="nav-item"><a href="#addresses" class="nav-link" data-bs-toggle="pill">Addresses</a></li>
    <li class="nav-item"><a href="#security" class="nav-link" data-bs-toggle="pill">Security</a></li>
  </ul>

  <!-- Mobile Accordion -->
  <div class="accordion d-md-none" id="mobAcc">
    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#profileMob">Profile</button></h2><div id="profileMob" class="accordion-collapse collapse show" data-bs-parent="#mobAcc"><div class="accordion-body"><?php include 'user_tabs/profile.php'; ?></div></div></div>
    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#ordersMob">Orders</button></h2><div id="ordersMob" class="accordion-collapse collapse" data-bs-parent="#mobAcc"><div class="accordion-body"><?php include 'user_tabs/orders.php'; ?></div></div></div>
    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#cartMob">Cart</button></h2><div id="cartMob" class="accordion-collapse collapse" data-bs-parent="#mobAcc"><div class="accordion-body"><?php include 'user_tabs/cart.php'; ?></div></div></div>
    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#paymentsMob">Payments</button></h2><div id="paymentsMob" class="accordion-collapse collapse" data-bs-parent="#mobAcc"><div class="accordion-body"><?php include 'user_tabs/payments.php'; ?></div></div></div>
    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#addrMob">Addresses</button></h2><div id="addrMob" class="accordion-collapse collapse" data-bs-parent="#mobAcc"><div class="accordion-body"><?php include 'user_tabs/addresses.php'; ?></div></div></div>
    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#secMob">Security</button></h2><div id="secMob" class="accordion-collapse collapse" data-bs-parent="#mobAcc"><div class="accordion-body"><?php include 'user_tabs/security.php'; ?></div></div></div>
  </div>

  <!-- Desktop Tab Content -->
  <div class="tab-content d-none d-md-block mt-4">
    <div class="tab-pane fade show active" id="profile"><?php include 'user_tabs/profile.php'; ?></div>
    <div class="tab-pane fade" id="orders"><?php include 'user_tabs/orders.php'; ?></div>
    <div class="tab-pane fade" id="cart"><?php include 'user_tabs/cart.php'; ?></div>
    <div class="tab-pane fade" id="payments"><?php include 'user_tabs/payments.php'; ?></div>
    <div class="tab-pane fade" id="addresses"><?php include 'user_tabs/addresses.php'; ?></div>
    <div class="tab-pane fade" id="security"><?php include 'user_tabs/security.php'; ?></div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/user_dashboard.js"></script>
</body>
</html>