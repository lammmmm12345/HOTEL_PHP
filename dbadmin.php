<?php
class dbadmin {
    private $conn;
    public function __construct() {
        $servername = "127.0.0.1";
        $username = "root";
        $password = "";
        $dbname = "webkhachsan";
        $this->conn = new mysqli($servername, $username, $password, $dbname);
        if ($this->conn->connect_error) {
            die("LỖI KẾT NỐI DATABASE: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8");
    }


    public function kiemTraDangNhap($tenDangNhap, $matKhau) {
        $sql = "SELECT * FROM admin WHERE TenDangNhap = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('s', $tenDangNhap);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($matKhau, $admin['MatKhau'])) {
                return $admin;
            }
        }
        return false;
    }

    public function layTatCaPhong() {
        $sql = "SELECT p.*, lp.TenLoai FROM phong p JOIN loaiphong lp ON p.MaLoaiPhong = lp.MaLoaiPhong ORDER BY p.MaPhong DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function layTatCaLoaiPhong() {
        $sql = "SELECT * FROM loaiphong ORDER BY MaLoaiPhong ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function themLoaiPhong($tenLoai, $moTa, $giaCoBan) {
        $sql = "INSERT INTO loaiphong (TenLoai, MoTa, GiaCoBan) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssd', $tenLoai, $moTa, $giaCoBan);
        
        if ($stmt->execute()) {
            return true;
        } else {
            return "Lỗi SQL: " . $stmt->error; 
        }
    }

    public function layThongTinMotLoaiPhong($id) {
        $sql = "SELECT * FROM loaiphong WHERE MaLoaiPhong = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function capNhatLoaiPhong($id, $tenLoai, $moTa, $giaCoBan) {
        $sql = "UPDATE loaiphong SET TenLoai = ?, MoTa = ?, GiaCoBan = ? WHERE MaLoaiPhong = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssdi', $tenLoai, $moTa, $giaCoBan, $id);
        
        if ($stmt->execute()) {
            return true;
        } else {
            return "Lỗi SQL: " . $stmt->error;
        }
    }
    public function __destruct() {
        $this->conn->close();
    }

    public function xoaLoaiPhong($id) {
        $sql = "DELETE FROM loaiphong WHERE MaLoaiPhong = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        
        if ($stmt->execute()) {
            return true;
        } else {
            if ($this->conn->errno == 1451) {
                return "Lỗi: Không thể xóa loại phòng này vì vẫn còn phòng đang sử dụng nó.";
            }
            return "Lỗi SQL: " . $stmt->error;
        }
    }
}
?>