<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'dbadmin.php';
$admin = new dbadmin();
$danhSachLoaiPhong = $admin->layTatCaLoaiPhong();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Loại Phòng</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .welcome { font-size: 1.2em; }
        .welcome a { margin-left: 20px; font-size: 0.8em; }
        .add-button {
            display: inline-block; margin-bottom: 20px; color: white; 
            background-color: #28a745; padding: 10px 15px; 
            text-decoration: none; border-radius: 5px;
        }
    </style>
</head>
<body>
    <p class="welcome">
        Xin chào, <strong><?php echo htmlspecialchars($_SESSION['admin_name']); ?></strong>!
        <a href="dashboard.php">Về trang chủ</a>
        <a href="logout.php">Đăng xuất</a>
    </p>
    <h1>Quản Lý Loại Phòng</h1>
    <p><a href="them-loai-phong.php" class="add-button">+ Thêm Loại Phòng Mới</a></p>
    <table>
        <thead>
            <tr>
                <th>Mã Loại Phòng</th>
                <th>Tên Loại</th>
                <th>Mô Tả</th>
                <th>Giá Cơ Bản (VNĐ)</th>
                <th>Hành Động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($danhSachLoaiPhong as $loaiPhong) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($loaiPhong['MaLoaiPhong']); ?></td>
                    <td><?php echo htmlspecialchars($loaiPhong['TenLoai']); ?></td>
                    <td><?php echo htmlspecialchars($loaiPhong['MoTa']); ?></td>
                    <td><?php echo number_format($loaiPhong['GiaCoBan']); ?></td>
                    ...
<td>
    <a href="sua-loai-phong.php?id=<?php echo $loaiPhong['MaLoaiPhong']; ?>" style="color: blue;">Sửa</a>
    
    <a href="xac-nhan-xoa-loai-phong.php?id=<?php echo $loaiPhong['MaLoaiPhong']; ?>" 
   style="color: red; margin-left: 10px;">Xóa</a>
</td>
...
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>