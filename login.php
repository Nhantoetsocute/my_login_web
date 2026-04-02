<?php
// login.php
session_start();
require_once 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    if (!empty($user) && !empty($pass)) {
        // Tìm user trong CSDL
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = :username");
        $stmt->bindParam(':username', $user);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Nếu user tồn tại và mật khẩu khớp
        if ($row && password_verify($pass, $row['password'])) {
            // Lưu thông tin vào session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            
            // Hiển thị thông báo và chuyển hướng bằng JavaScript
            echo "<script>
                alert('Đăng nhập thành công!');
                window.location.href = 'welcome.php';
            </script>";
            exit();
        } else {
            $message = "Đăng nhập thất bại! Sai tên đăng nhập hoặc mật khẩu.";
        }
    } else {
        $message = "Vui lòng nhập đầy đủ thông tin!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng Nhập</h2>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Tên người dùng:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Đăng Nhập</button>
        </form>
        <div class="message"><?php echo $message; ?></div>
        <a href="register.php" class="link">Chưa có tài khoản? Đăng ký tại đây</a>
    </div>
</body>
</html>