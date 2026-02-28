<?php
require_once 'config.php';
// already logged-in redirect
if(isset($_SESSION['user_id'])){
  header('Location: '.$_SESSION['dashboard']); exit;
}
?>
<!doctype html>
<html data-theme="<?= $_SESSION['theme'] ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login – Celebration Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/theme.css">
  <style>
    .nav-pills .nav-link.active{background:var(--primary);}
    .toast-container{position:fixed;top:20px;right:20px;z-index:9999}
    #captchaLab{font-weight:bold;font-size:1.2rem}
  </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container py-5" style="max-width:500px">
  <h2 class="text-center mb-4">Welcome Back</h2>

  <!-- Tabs -->
  <ul class="nav nav-pills justify-content-center mb-4" id="logTab">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="pill" href="#tabLUser">User</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#tabLAdmin">Admin</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#tabLPartner">Partner</a></li>
  </ul>

  <div class="tab-content">
    <!-- ====== USER LOGIN ====== -->
    <div class="tab-pane fade show active" id="tabLUser">
      <form id="formLUser" class="needs-validation" novalidate>
        <input type="hidden" name="type" value="user">
        <div class="mb-3"><label class="form-label">UserID / Email / Mobile</label><input type="text" name="uident" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="password" name="pwd" class="form-control" required></div>
        <div class="mb-3">
          <label id="captchaLab"><?= $n1=rand(1,9); $n2=rand(1,9); echo "$n1 + $n2 = ?"; ?></label>
          <input type="number" class="form-control" name="captcha" required>
          <input type="hidden" name="cans" value="<?= $n1+$n2 ?>">
        </div>
        <div class="d-grid"><button class="btn btn-primary">Login</button></div>
        <div class="text-center mt-3"><a href="#" class="text-decoration-none fp-link">Forgot ID / Password ?</a></div>
      </form>
    </div>

    <!-- ====== ADMIN LOGIN ====== -->
    <div class="tab-pane fade" id="tabLAdmin">
      <form id="formLAdmin" class="needs-validation" novalidate>
        <input type="hidden" name="type" value="admin">
        <div class="mb-3"><label class="form-label">AdminID / Email / Mobile</label><input type="text" name="uident" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="password" name="pwd" class="form-control" required></div>
        <div class="mb-3">
          <label id="captchaLab2"><?= $m1=rand(1,9); $m2=rand(1,9); echo "$m1 + $m2 = ?"; ?></label>
          <input type="number" class="form-control" name="captcha" required>
          <input type="hidden" name="cans" value="<?= $m1+$m2 ?>">
        </div>
        <div class="d-grid"><button class="btn btn-danger">Login</button></div>
        <div class="text-center mt-3"><a href="#" class="text-decoration-none fp-link">Forgot ID / Password ?</a></div>
      </form>
    </div>

    <!-- ====== PARTNER LOGIN ====== -->
    <div class="tab-pane fade" id="tabLPartner">
      <form id="formLPartner" class="needs-validation" novalidate>
        <input type="hidden" name="type" value="partner">
        <div class="mb-3"><label class="form-label">PartnerID / Email / Mobile</label><input type="text" name="uident" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="password" name="pwd" class="form-control" required></div>
        <div class="mb-3">
          <label id="captchaLab3"><?= $p1=rand(1,9); $p2=rand(1,9); echo "$p1 + $p2 = ?"; ?></label>
          <input type="number" class="form-control" name="captcha" required>
          <input type="hidden" name="cans" value="<?= $p1+$p2 ?>">
        </div>
        <div class="d-grid"><button class="btn btn-success">Login</button></div>
        <div class="text-center mt-3"><a href="#" class="text-decoration-none fp-link">Forgot ID / Password ?</a></div>
      </form>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="toast-container"></div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/login.js"></script>
</body>
</html>