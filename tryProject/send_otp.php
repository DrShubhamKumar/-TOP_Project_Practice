<?php
session_start();

// Include PHPMailer without Composer
require __DIR__ . '/vendor/PHPMailer/Exception.php';
require __DIR__ . '/vendor/PHPMailer/PHPMailer.php';
require __DIR__ . '/vendor/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $messageText = $_POST['message'];

    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['userdata'] = $_POST;

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "sk9967385@gmail.com";
        $mail->Password = "btge cxey xhak yloa"; // App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;  // Correct Gmail Port

        $mail->setFrom("sk9967385@gmail.com", "Contact Form");
        $mail->addAddress($email, $name);

        if (!empty($_FILES['attachment']['name'])) {
            $mail->addAttachment($_FILES['attachment']['tmp_name'], $_FILES['attachment']['name']);
        }

        $mail->isHTML(true);
        $mail->Subject = "Your OTP Verification Code";
        $mail->Body = "
            <h3>Hello $name,</h3>
            <p>Your OTP:</p>
            <h2>$otp</h2>
            <p>Message:</p>
            <p>$messageText</p>
        ";

        $mail->send();
        echo "<h2>OTP has been  send mail:</h2>";
        echo '<a href="verify_otp.php">Verified OTP</a>';

    } catch (Exception $e) {
        echo "Error: {$mail->ErrorInfo}";
    }
}
?>
