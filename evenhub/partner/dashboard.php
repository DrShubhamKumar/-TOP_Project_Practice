<?php
require_once '../config.php';
if($_SESSION['role']!=='partner'){ header('Location:../login.php'); exit; }
$pid = $_SESSION['user_id'];
$ptype = $_SESSION['extra']; // Delivery / Resource Supplier / Investor
?>
<!doctype html>
<html data-theme="<?= $_SESSION['theme'] ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Partner Dashboard – Celebration Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/theme.css">
  <link rel="stylesheet" href="assets/css/partner.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB41DRUbKWJHPxaFjMAwdrzdkzbAjue5TY&callback=initMap" async defer></script>
</head>
<body>
<?php include '../header.php'; ?>
<div class="container-fluid">
  <div class="row">
    <!-- Role Banner -->
    <div class="col-12 mb-3">
      <div class="alert alert-<?= $ptype=='Delivery'?'info':($ptype=='Resource Supplier'?'warning':'success') ?> d-flex justify-content-between align-items-center">
        <span class="fw-bold"><?= $ptype ?> Dashboard</span>
        <button class="btn btn-sm btn-outline-dark" id="instructionBtn">📖 Instructions</button>
      </div>
    </div>

<!-- Dynamic Content -->
<div class="col-12" id="contentArea">
  <?php
    switch($ptype){
      case 'Delivery Partner':        include 'delivery_home.php';        break;
      case 'Resource Supplier':       include 'supplier_home.php';        break;
      case 'Investor':                include 'investor_home.php';        break;
      default:                        echo '<div class="alert alert-danger">Unknown partner type</div>';
    }
  ?>
</div>
  </div>
</div>
<!-- Instructions Modal -->
<div class="modal fade" id="instructionModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title"><?= $ptype ?> Instructions</h5></div>
      <div class="modal-body" id="instructionBody"></div>
    </div>
  </div>
</div>
<script src="assets/js/partner.js"></script>
<script>
  const partnerType = "<?= $ptype ?>";
  const partnerId   = "<?= $pid ?>";
</script>
</body>
</html>