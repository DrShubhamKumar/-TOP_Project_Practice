<?php
require_once '../config.php';
session_start();
header('Content-Type: application/json');

$uid = $_SESSION['user_id'] ?? 0;
if (!$uid) { echo json_encode(['ok' => false, 'msg' => 'Login required']); exit; }

// File received
if (!isset($_FILES['pic']) || $_FILES['pic']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['ok' => false, 'msg' => 'Upload failed']); exit;
}

$file = $_FILES['pic'];
$maxSize = 2 * 1024 * 1024; // 2 MB
$allowed = ['jpg', 'jpeg', 'png', 'gif'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) { echo json_encode(['ok' => false, 'msg' => 'Only JPG/PNG/GIF']); exit; }
if ($file['size'] > $maxSize) { echo json_encode(['ok' => false, 'msg' => 'Max 2 MB']); exit; }

// Create folder if missing
$folder = '../uploads/profiles/';
if (!is_dir($folder)) mkdir($folder, 0777, true);

// Unique name
$newName = time() . '_' . uniqid() . '.' . $ext;
$path = $folder . $newName;

if (move_uploaded_file($file['tmp_name'], $path)) {
    // Delete old pic if exists
    $old = $conn->query("SELECT profile_pic FROM users WHERE id=$uid")->fetch_assoc()['profile_pic'] ?? '';
    if ($old && file_exists($folder . $old)) unlink($folder . $old);

    // Update DB
    $conn->query("UPDATE users SET profile_pic='$newName' WHERE id=$uid");
    echo json_encode(['ok' => true, 'msg' => 'Photo updated', 'url' => $path]);
} else {
    echo json_encode(['ok' => false, 'msg' => 'Move failed']);
}
?>