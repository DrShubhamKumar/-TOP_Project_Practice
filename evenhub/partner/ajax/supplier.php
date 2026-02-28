<?php
require_once '../../config.php';
$pid = $_POST['pid'] ?? $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

switch ($action) {
  case 'loadStock':
    $sql = "SELECT p.id,p.name,p.brand,p.price,p.discount,p.category,IFNULL(s.stock_left,0) as stock_left
            FROM products p
            LEFT JOIN supplier_stock s ON s.product_id=p.id AND s.supplier_id=$pid
            ORDER BY p.name";
    echo json_encode(['data' => $conn->query($sql)->fetch_all(MYSQLI_ASSOC)]);
    break;

  case 'stockIn':
    $product_id = (int)$_POST['product_id'];
    $qty = (int)$_POST['qty'];
    $conn->query("INSERT INTO supplier_stock(supplier_id,product_id,qty_in,qty_out) VALUES ($pid,$product_id,$qty,0) ON DUPLICATE KEY UPDATE qty_in=qty_in+$qty");
    echo json_encode(['ok' => true]);
    break;

  case 'stockOut':
    $product_id = (int)$_POST['product_id'];
    $qty = (int)$_POST['qty'];
    $conn->query("UPDATE supplier_stock SET qty_out=qty_out+$qty WHERE supplier_id=$pid AND product_id=$product_id");
    echo json_encode(['ok' => true]);
    break;

  case 'lowStock':
    $sql = "SELECT p.name,IFNULL(s.stock_left,0) as lefts FROM products p LEFT JOIN supplier_stock s ON s.product_id=p.id AND s.supplier_id=$pid WHERE IFNULL(s.stock_left,0)<5";
    echo json_encode(['data' => $conn->query($sql)->fetch_all(MYSQLI_ASSOC)]);
    break;

  default:
    echo json_encode(['ok' => false, 'msg' => 'Bad action']);
}
?>