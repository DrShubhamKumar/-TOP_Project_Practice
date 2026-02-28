<?php
require_once '../../config.php';
if($_SESSION['role']!=='admin') die('Forbidden');

$id   =(int)$_POST['id'];
$status=$conn->real_escape_string($_POST['status']);
$conn->query("UPDATE orders SET status='$status' WHERE id=$id");
echo json_encode(['ok'=>true]);
?>