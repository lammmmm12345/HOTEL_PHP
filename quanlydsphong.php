<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'dbadmin.php';
$admin = new dbadmin();
$danhSachPhong = $admin->layTatCaPhong();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Danh Sách Phòng</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .welcome { font-size: 1.2em; }
        .welcome a { margin-left: 20px; font-size: 0.8em; }
    </style>
</head>
<body>
    <p class="welcome">
        Xin chào, <strong><?php echo htmlspecialchars($_SESSION['admin_name']); ?></strong>!
        <a href="dashboard.php">Về trang chủ</a>
        <a href="logout.php">Đăng xuất</a>
    </p>
    <h1>Quản Lý Danh Sách Phòng</h1>
    <table>
        <thead>
            <tr>
                <th>Mã Phòng</th>
                <th>Tên Phòng</th>
                <th>Loại Phòng</th>
                <th>Giá Phòng (VNĐ)</th>
                <th>Tình Trạng</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($danhSachPhong as $phong) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($phong['MaPhong']); ?></td>
                    <td><?php echo htmlspecialchars($phong['TenPhong']); ?></td>
                    <td><?php echo htmlspecialchars($phong['TenLoai']); ?></td>
                    <td><?php echo number_format($phong['GiaPhong']); ?></td>
                    <td><?php echo htmlspecialchars($phong['TinhTrang']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>