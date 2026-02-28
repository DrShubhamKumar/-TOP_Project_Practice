<?php
require_once '../config.php';
header('Content-Type: application/json');
$id = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'];
echo json_encode($conn->query("SELECT * FROM addresses WHERE id=$id AND user_id=$uid")->fetch_assoc() ?: []);
?>