<?php
require_once '../config.php';
header('Content-Type: application/json');
$uid = $_SESSION['user_id'] ?? 0;
if (!$uid) { echo json_encode(['ok' => false, 'msg' => 'Login required']); exit; }

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

switch ($action) {
  case 'add':
    $conn->query("INSERT INTO cart(user_id,product_id,qty) VALUES ($uid,$id,1) ON DUPLICATE KEY UPDATE qty=qty+1");
    echo json_encode(['ok' => true, 'msg' => 'Added to cart']);
    break;

  case 'plus':
    $conn->query("UPDATE cart SET qty=qty+1 WHERE user_id=$uid AND product_id=$id");
    echo json_encode(['ok' => true]);
    break;

  case 'minus':
    $conn->query("UPDATE cart SET qty=qty-1 WHERE user_id=$uid AND product_id=$id AND qty>1");
    echo json_encode(['ok' => true]);
    break;

  case 'remove':
    $conn->query("DELETE FROM cart WHERE user_id=$uid AND product_id=$id");
    echo json_encode(['ok' => true]);
    break;

  default:
    echo json_encode(['ok' => false, 'msg' => 'Bad action']);
}
?>