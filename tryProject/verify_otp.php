<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>OTP Verify</title>
<style>
    body {
        background: #f6f6f6;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        font-family: Arial;
    }
    .box {
        background: white;
        padding: 30px;
        border-radius: 10px;
        width: 350px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    input, button {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    button {
        background: green;
        color: white;
        cursor: pointer;
    }
</style>
</head>
<body>

<div class="box">
    <h2>OTP Verify</h2>
    <form method="POST">
        <input type="number" name="otp" placeholder="Enter OTP:" required>
        <button type="submit">Verify</button>
    </form>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if ($_POST['otp'] == $_SESSION['otp']) {
        echo "<h3 style='color:green;text-align:center;'>OTP is successfully verified</h3>";
    } else {
        echo "<h3 style='color:red;text-align:center;'>Incorrect OTP! Try Again</h3>";
    }
}
?>

</body>
</html>
