<?php require_once 'config.php'; ?>
<!doctype html>
<html data-theme="<?= $_SESSION['theme'] ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register – Celebration Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/theme.css">
  <style>
    .nav-pills .nav-link.active{background:var(--primary);border-color:var(--primary)}
    .toast-container{position:fixed;top:20px;right:20px;z-index:9999}
  </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
  <h2 class="text-center mb-4">Create Your Account</h2>

  <!-- Tabs -->
  <ul class="nav nav-pills justify-content-center mb-4" id="regTab" role="tablist">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="pill" href="#tabUser">User</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#tabAdmin">Admin</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#tabPartner">Partner</a></li>
  </ul>

  <div class="tab-content">
    <!-- ====== USER TAB ====== -->
    <div class="tab-pane fade show active" id="tabUser">
      <form id="formUser" class="row g-3 needs-validation" novalidate>
        <div class="col-md-6"><label class="form-label">Name*</label><input type="text" name="name" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Mobile*</label><input type="tel" name="mobile" pattern="[0-9]{10}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Email*</label><input type="email" name="email" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Date of Birth*</label><input type="date" name="dob" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Gender*</label>
          <select name="gender" class="form-select" required><option value="">Choose</option><option>Female</option><option>Male</option><option>Other</option></select>
        </div>
        <div class="col-md-6"><label class="form-label">Marital Status*</label>
          <select name="married" class="form-select" required>
            <option value="">Choose</option><option>Single</option><option>Married</option><option>Upcoming</option>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">UserID* (unique)</label><input type="text" name="uid" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Password*</label><input type="password" name="pwd" minlength="6" class="form-control" required></div>
        <div class="col-12"><button class="btn btn-primary w-100" type="submit">Send OTP</button></div>
      </form>
    </div>

    <!-- ====== ADMIN TAB ====== -->
    <div class="tab-pane fade" id="tabAdmin">
      <form id="formAdmin" class="row g-3 needs-validation" novalidate>
        <div class="col-md-6"><label class="form-label">Role*</label>
          <select name="role" class="form-select" required><option value="">Select Role</option><option>CEO</option><option>Founder</option><option>HR</option><option>Product Management</option></select>
        </div>
        <div class="col-md-6"><label class="form-label">Email*</label><input type="email" name="email" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Mobile*</label><input type="tel" name="mobile" pattern="[0-9]{10}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">AdminID*</label><input type="text" name="uid" class="form-control" required></div>
        <div class="col-md-12"><label class="form-label">Password*</label><input type="password" name="pwd" minlength="6" class="form-control" required></div>
        <div class="col-12"><button class="btn btn-danger w-100" type="submit">Send OTP</button></div>
      </form>
    </div>

    <!-- ====== PARTNER TAB ====== -->
    <div class="tab-pane fade" id="tabPartner">
      <form id="formPartner" class="row g-3 needs-validation" novalidate>
        <div class="col-md-6"><label class="form-label">Full Name*</label><input type="text" name="name" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Email*</label><input type="email" name="email" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Mobile*</label><input type="tel" name="mobile" pattern="[0-9]{10}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Partner Type*</label>
          <select name="type" class="form-select" required><option value="">Choose</option><option>Delivery Partner</option><option>Resource Supplier</option><option>Investor</option></select>
        </div>
        <div class="col-md-6"><label class="form-label">PartnerID*</label><input type="text" name="uid" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Password*</label><input type="password" name="pwd" minlength="6" class="form-control" required></div>
        <div class="col-12"><button class="btn btn-success w-100" type="submit">Send OTP</button></div>
      </form>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="toast-container"></div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/register.js"></script>
<?php include 'includes/footer.php'; ?>