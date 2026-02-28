<?php

// Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('../config.php');

/* ---- CORRECT PHPMailer PATHS ----
   Because your folder has these files:
   vendor/PHPMailer/PHPMailer.php
   vendor/PHPMailer/SMTP.php
   vendor/PHPMailer/Exception.php
*/
require_once __DIR__ . '/../vendor/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../vendor/PHPMailer/SMTP.php';
require_once __DIR__ . '/../vendor/PHPMailer/Exception.php';

// Load classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

header('Content-Type: application/json');

$resp = ['success' => false, 'msg' => 'Unknown error'];

/* Validate Inputs */
$type   = $_POST['type'] ?? '';
$email  = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$mobile = preg_replace('/\D/', '', $_POST['mobile'] ?? '');

if (!$email || !$mobile) {
    $resp['msg'] = 'Invalid email/mobile';
    echo json_encode($resp);
    exit;
}

$uid = $_POST['uid'] ?? '';

/* Check if UID exists */
$stmt = $conn->prepare("SELECT id FROM users WHERE user_id=?");
$stmt->bind_param('s', $uid);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows) {
    $resp['msg'] = 'UserID already taken';
    echo json_encode($resp);
    exit;
}

/* Generate OTP */
$otp = rand(100000, 999999);

$_SESSION['otp']         = $otp;
$_SESSION['otp_email']   = $email;
$_SESSION['otp_payload'] = $_POST;

/* Send OTP */
$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'sk9967385@gmail.com';
    $mail->Password   = 'btge cxey xhak yloa';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('no-reply@celebrationhub.com', 'Celebration Hub');
    $mail->addAddress($email);

    $mail->Subject = 'Your OTP for Registration';
    $mail->Body    = "Hi,\nYour OTP is: $otp\nValid for 10 minutes.\n\n– Celebration Hub";

    $mail->send();

    $resp = ['success' => true, 'msg' => 'OTP sent to your email'];

} catch (Exception $e) {
    $resp['msg'] = 'Mail error: ' . $mail->ErrorInfo;
}

echo json_encode($resp);
?>
