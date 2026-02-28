<?php
// Common authentication / permission checks
session_start();
require_once __DIR__ . '/../config.php';

/* If user is NOT logged-in, redirect to login */
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

/* Optional: Role-based quick check */
$allowedRoles = ['user', 'admin', 'partner'];
if (!in_array($_SESSION['role'] ?? '', $allowedRoles)) {
    $_SESSION['error'] = 'Unauthorized role';
    header('Location: logout.php');
    exit;
}

/* Optional: Blocked user check */
if (($_SESSION['is_blocked'] ?? 0) == 1) {
    session_destroy();
    header('Location: login.php?blocked=1');
    exit;
}
?>