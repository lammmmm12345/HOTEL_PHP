<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once 'dbadmin.php';

    $id = $_POST['id'];
    $tenLoai = $_POST['tenloai'];
    $moTa = $_POST['mota'];
    $giaCoBan = $_POST['giacoban'];

    $admin = new dbadmin();
    $ketQua = $admin->capNhatLoaiPhong($id, $tenLoai, $moTa, $giaCoBan);

    if ($ketQua === true) {
        header("Location: quan-ly-loai-phong.php?success=2");
    } else {
        echo "<h1>Cập Nhật Thất Bại!</h1>";
        echo "<p>Lý do:</p>";
        echo "<p style='color:red; background:#eee; padding:10px; font-family: monospace;'>" . htmlspecialchars($ketQua) . "</p>";
        echo "<a href='javascript:history.back()'>Nhấn vào đây để quay lại form</a>";
    }
    exit();
} else {
    header("Location: dashboard.php");
    exit();
}
?>