<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}
include '../config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Celebration Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body data-theme="light">
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-user me-2"></i>My Account</h6>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="#profile" class="list-group-item list-group-item-action active">
                            <i class="fas fa-user-circle me-2"></i>Profile
                        </a>
                        <a href="#orders" class="list-group-item list-group-item-action">
                            <i class="fas fa-shopping-bag me-2"></i>Order History
                        </a>
                        <a href="#payments" class="list-group-item list-group-item-action">
                            <i class="fas fa-credit-card me-2"></i>Payment History
                        </a>
                        <a href="#cart" class="list-group-item list-group-item-action">
                            <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
                        </a>
                        <a href="#address" class="list-group-item list-group-item-action">
                            <i class="fas fa-map-marker-alt me-2"></i>Address Book
                        </a>
                        <a href="#settings" class="list-group-item list-group-item-action">
                            <i class="fas fa-cog me-2"></i>Settings
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <!-- Welcome Message -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h4>Welcome back, <?php echo $_SESSION['user_name'] ?? 'User'; ?>! 👋</h4>
                        <p class="text-muted">Here's your activity summary</p>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-shopping-bag fa-2x text-primary mb-2"></i>
                                <h5>5 Orders</h5>
                                <p class="text-muted">Total Orders</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-rupee-sign fa-2x text-success mb-2"></i>
                                <h5>₹8,499</h5>
                                <p class="text-muted">Total Spent</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-heart fa-2x text-danger mb-2"></i>
                                <h5>12 Items</h5>
                                <p class="text-muted">Wishlist</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Section -->
                <div class="card" id="profile">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Profile Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Profile">
                                <button class="btn btn-sm btn-outline-primary">Change Photo</button>
                            </div>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label"><strong>Full Name</strong></label>
                                        <p>John Doe</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label"><strong>Email</strong></label>
                                        <p>john@example.com</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label"><strong>Mobile</strong></label>
                                        <p>+91 9876543210</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label"><strong>Member Since</strong></label>
                                        <p>January 2024</p>
                                    </div>
                                </div>
                                <button class="btn btn-primary">Edit Profile</button>
                            </div>
                        </div>
                    </div_
