<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
        header("Location: quan-ly-loai-phong.php");
        exit();
    }

    require_once 'dbadmin.php';
    $admin = new dbadmin();
    $id = $_POST['id'];

    $ketQua = $admin->xoaLoaiPhong($id);
    if ($ketQua === true) {
        header("Location: quan-ly-loai-phong.php?success=3");
    } else {
        echo "<h1>Xóa Thất Bại!</h1>";
        echo "<p>Lý do:</p>";
        echo "<p style='color:red; background:#eee; padding:10px; font-family: monospace;'>" . htmlspecialchars($ketQua) . "</p>";
        echo "<a href='quan-ly-loai-phong.php'>Nhấn vào đây để quay lại danh sách</a>";
    }
    exit();
    
} else {
    header("Location: quan-ly-loai-phong.php");
    exit();
}
?>