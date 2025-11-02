<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập Quản trị</title>
</head>
<body>
    <form action="xuly-login.php" method="POST">
        <h2>Đăng nhập Trang Quản Trị</h2>
        
        <?php
        if (isset($_GET['error'])) {
            echo '<p class="error">Tên đăng nhập hoặc mật khẩu không đúng!</p>';
        }
        ?>

        <div>
            <label for="username">Tên đăng nhập:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div>
            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Đăng nhập</button>
    </form>
</body>
</html>