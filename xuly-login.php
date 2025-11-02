<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    require_once 'dbadmin.php';
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $admin = new dbadmin();
    $adminInfo = $admin->kiemTraDangNhap($username, $password);

    if ($adminInfo) {
        $_SESSION['admin_id'] = $adminInfo['MaAdmin'];
        $_SESSION['admin_name'] = $adminInfo['HoTen'];

        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: login.php?error=1");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>