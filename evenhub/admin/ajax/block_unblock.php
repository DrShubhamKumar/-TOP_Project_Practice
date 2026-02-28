<?php
require_once '../../config.php';
if($_SESSION['role']!=='admin') die('Forbidden');

$id =(int)$_POST['id'];
$cur=(int)$_POST['current'];
$new=$cur?0:1;
$conn->query("UPDATE users SET is_blocked=$new WHERE id=$id");
echo json_encode(['ok'=>true,'new'=>$new]);
?>