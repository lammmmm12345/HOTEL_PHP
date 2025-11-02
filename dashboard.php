<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Quản Trị</title>
</head>
<body>
    <h1>Chào mừng, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</h1>
    <p>Bạn đã đăng nhập thành công vào trang quản trị.</p>
    
    <p><a href="quanlydsphong.php">Quản lý danh sách phòng</a></p>
    <p><a href="quan-ly-loai-phong.php">Quản lý loại phòng</a></p>
    
    <p><a href="logout.php">Đăng xuất</a></p>
</body>
</html>