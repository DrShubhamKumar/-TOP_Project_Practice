<?php
// session_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost:3307';
$user = 'root';
$pass = '';
$db   = 'evenhub';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

/* Theme Switcher */
if (!isset($_SESSION['theme'])) $_SESSION['theme'] = 'light';
if (isset($_GET['theme'])) {
    $_SESSION['theme'] = $_GET['theme']=='dark'?'dark':'light';
    header("Location: ".$_SERVER['PHP_SELF']); exit;
}
?>