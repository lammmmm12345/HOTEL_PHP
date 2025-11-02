<?php
$conn = new mysqli("127.0.0.1", "root", "", "webkhachsan");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8");

$username = "admin";
$password = "123456";
$hoten = "Admin Quản Trị";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO admin (TenDangNhap, MatKhau, HoTen, QuyenHan) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$quyen = "SuperAdmin";
$stmt->bind_param('ssss', $username, $hashed_password, $hoten, $quyen);

if ($stmt->execute()) {
    echo "Tạo tài khoản admin thành công!";
    echo "<br>Tên đăng nhập: " . $username;
    echo "<br>Mật khẩu: " . $password;
} else {
    echo "Lỗi: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>