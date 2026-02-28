<?php require_once(__DIR__ . '/../config.php'); ?>
<!doctype html>
<html lang="en" data-theme="<?= htmlspecialchars($_SESSION['theme']) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Celebration Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="assets/css/theme.css"><!-- our custom theme -->
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">
        <img src="assets/images/logo.png" height="40" class="me-2">
        Celebration Hub
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
        <form class="d-flex ms-auto me-3" method="get" action="search.php">
            <input class="form-control me-2" type="search" name="q" placeholder="Search products…" required>
            <button class="btn btn-outline-light" type="submit">Search</button>
        </form>
        <ul class="navbar-nav mb-2 mb-lg-0">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Theme</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="?theme=light">Light</a></li>
                <li><a class="dropdown-item" href="?theme=dark">Dark</a></li>
                <li><a class="dropdown-item" href="?theme=vibrant">Vibrant</a></li>
                <li><a class="dropdown-item" href="?theme=elegant">Elegant</a></li>
                <li><a class="dropdown-item" href="?theme=high-energy">High-Energy</a></li>
              </ul>
            </li>
            <?php if(isset($_SESSION['user_id'])): ?>
              <li class="nav-item"><a class="nav-link" href="user_dashboard.php">Dashboard</a></li>
              <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
              <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <?php endif; ?>
            <li class="nav-item"><a class="nav-link" href="cart.php">🛒 Cart</a></li>
        </ul>
    </div>
  </div>
</nav>