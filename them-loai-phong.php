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
    <title>Thêm Loại Phòng Mới</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 500px; margin: 20px 0; padding: 20px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 8px; }
        div { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea {
            width: 100%; padding: 8px; box-sizing: border-box; 
            border: 1px solid #ccc; border-radius: 4px;
        }
        textarea { min-height: 100px; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .back-link { font-size: 0.9em; }
    </style>
</head>
<body>
    <p class="back-link"><a href="quan-ly-loai-phong.php">← Quay lại danh sách</a></p>
    <h1>Thêm Loại Phòng Mới</h1>
    <form action="xuly-them-loai-phong.php" method="POST">
        <div>
            <label for="tenloai">Tên Loại Phòng:</label>
            <input type="text" id="tenloai" name="tenloai" required>
        </div>
        <div>
            <label for="mota">Mô Tả:</label>
            <textarea id="mota" name="mota"></textarea>
        </div>
        <div>
            <label for="giacoban">Giá Cơ Bản (VNĐ):</label>
            <input type="number" id="giacoban" name="giacoban" step="1000" min="0" required>
        </div>
        <div>
            <button type="submit">Lưu Lại</button>
        </div>
    </form>
</body>
</html>