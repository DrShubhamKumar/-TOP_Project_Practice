<?php
require_once '../config.php';
session_start();
header('Content-Type: application/json');

$uid = $_SESSION['user_id'] ?? 0;
if (!$uid) { echo json_encode(['ok' => false, 'msg' => 'Login required']); exit; }

$old   = $_POST['old']   ?? '';
$new   = $_POST['new']   ?? '';
$conf  = $_POST['conf']  ?? '';

if (!$old || !$new || !$conf) { echo json_encode(['ok' => false, 'msg' => 'All fields required']); exit; }
if ($new !== $conf) { echo json_encode(['ok' => false, 'msg' => 'New passwords do not match']); exit; }
if (strlen($new) < 6) { echo json_encode(['ok' => false, 'msg' => 'Minimum 6 characters']); exit; }

// verify old password
$stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
$stmt->bind_param('i', $uid);
$stmt->execute(); $stmt->store_result();
$stmt->bind_result($hash); $stmt->fetch();
if (!password_verify($old, $hash)) { echo json_encode(['ok' => false, 'msg' => 'Current password wrong']); exit; }

// update
$newHash = password_hash($new, PASSWORD_BCRYPT);
$conn->prepare("UPDATE users SET password=? WHERE id=?")->execute([$newHash, $uid]);

echo json_encode(['ok' => true, 'msg' => 'Password changed successfully']);
?>