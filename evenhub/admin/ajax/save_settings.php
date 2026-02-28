<?php
require_once '../../config.php';

// Only admin can save
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'msg' => 'Forbidden']);
    exit;
}

$gst   = (float) ($_POST['gst'] ?? 18);
$del   = (float) ($_POST['delivery_charge'] ?? 49);
$gw    = $_POST['gateway'] ?? 'razorpay';

// update or insert
$conn->query("INSERT INTO settings (k,val) VALUES ('gst','$gst') ON DUPLICATE KEY UPDATE val='$gst'");
$conn->query("INSERT INTO settings (k,val) VALUES ('delivery_charge','$del') ON DUPLICATE KEY UPDATE val='$del'");
$conn->query("INSERT INTO settings (k,val) VALUES ('gateway','$gw') ON DUPLICATE KEY UPDATE val='$gw'");

echo json_encode(['ok' => true, 'msg' => 'Settings saved']);
?>