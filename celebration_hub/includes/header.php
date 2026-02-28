<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Celebration Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body data-theme="light">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-birthday-cake me-2"></i>
                Celebration Hub
            </a>
            
            <div class="d-flex">
                <button class="btn btn-outline-secondary me-2 theme-toggle">
                    <i class="fas fa-moon"></i>
                </button>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="user/dashboard.php" class="btn btn-primary">Dashboard</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-outline-primary me-2">Register</a>
                    <a href="login.php" class="btn btn-primary">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
