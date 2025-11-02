<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: quan-ly-loai-phong.php");
    exit();
}
require_once 'dbadmin.php';
$admin = new dbadmin();
$id = $_GET['id'];
$loaiPhong = $admin->layThongTinMotLoaiPhong($id); 
if (!$loaiPhong) {
    header("Location: quan-ly-loai-phong.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác Nhận Xóa</title>
</head>
<body>
    <div class="container">
        <h1>Xác Nhận Xóa</h1>
        <p>Bạn có thực sự muốn xóa loại phòng:</p>
        <p><strong>"<?php echo htmlspecialchars($loaiPhong['TenLoai']); ?>"</strong>?</p>
        <p>Hành động này không thể hoàn tác.</p>
        
        <div class="buttons">
            <a href="quan-ly-loai-phong.php" class="cancel-btn">Không, Quay Lại</a>
            
            <form action="xuly-xoa-loai-phong.php" method="POST" style="display: inline;">
                <input type="hidden" name="id" value="<?php echo $loaiPhong['MaLoaiPhong']; ?>">
                <button type="submit" class="delete-btn">Có, Xóa</button>
            </form>
        </div>
    </div>
</body>
</html>