<?php
session_start();
include '../config/database.php';

if($_POST){
    $admin_id = $_POST['admin_id'];
    $password = $_POST['password'];
    
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM admins WHERE admin_id = :admin_id AND password = :password";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':admin_id', $admin_id);
    $stmt->bindParam(':password', md5($password));
    
    if($stmt->execute()){
        if($stmt->rowCount() == 1){
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['admin_name'] = $row['name'];
            $_SESSION['admin_role'] = $row['role'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid Admin ID or Password'); window.location='login.php';</script>";
        }
    }
}
?>
