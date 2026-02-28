<?php
require_once '../../config.php';
$pid = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

switch ($action) {
  case 'loadAssigned':
    $today = date('Y-m-d');
    $sql = "SELECT o.id,o.total_price,o.payment_method,o.status,u.name,u.mobile,a.address,a.city,a.state,a.pincode,a.fullname,a.lat,a.lng
            FROM orders o
            JOIN users u ON o.user_id=u.id
            JOIN addresses a ON a.id=o.address_id
            LEFT JOIN partner_delivery d ON d.order_id=o.id AND d.partner_id=$pid
            WHERE DATE(o.created_at)='$today' AND (d.status IS NULL OR d.status!='delivered')
            ORDER BY o.id DESC";
    echo json_encode(['data' => $conn->query($sql)->fetch_all(MYSQLI_ASSOC)]);
    break;

  case 'accept':
    $oid = (int)$_POST['order_id'];
    $conn->query("INSERT INTO partner_delivery(order_id,partner_id,status) VALUES ($oid,$pid,'assigned')");
    echo json_encode(['ok' => true]);
    break;

  case 'picked':
    $oid = (int)$_POST['order_id'];
    $conn->query("UPDATE partner_delivery SET status='picked',pickup_time=NOW() WHERE order_id=$oid AND partner_id=$pid");
    echo json_encode(['ok' => true]);
    break;

  case 'ontheway':
    $oid = (int)$_POST['order_id'];
    $conn->query("UPDATE partner_delivery SET status='ontheway' WHERE order_id=$oid AND partner_id=$pid");
    echo json_encode(['ok' => true]);
    break;

  case 'delivered':
    $oid = (int)$_POST['order_id'];
    $sign = $_POST['signature'] ?? '';
    if ($sign) {
      $signFile = time().'.png';
      file_put_contents("../uploads/signatures/$signFile", base64_decode(str_replace('data:image/png;base64,', '', $sign)));
      $conn->query("UPDATE partner_delivery SET status='delivered',delivery_time=NOW(),signature='$signFile' WHERE order_id=$oid AND partner_id=$pid");
      $conn->query("UPDATE orders SET status='Delivered' WHERE id=$oid");
    }
    echo json_encode(['ok' => true]);
    break;

  case 'updateLocation':
    $lat = (float)$_POST['lat'];
    $lng = (float)$_POST['lng'];
    $conn->query("UPDATE partner_delivery SET partner_lat=$lat,partner_lng=$lng WHERE partner_id=$pid AND DATE(created_at)=CURDATE()");
    echo json_encode(['ok' => true]);
    break;

  default:
    echo json_encode(['ok' => false, 'msg' => 'Bad action']);
}
?>