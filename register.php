<?php
// register.php
require_once 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    if (!empty($user) && !empty($pass)) {
        // Băm mật khẩu để bảo mật
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

        // Sử dụng Prepared Statement để chống SQL Injection
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
        $stmt->bindParam(':username', $user);
        $stmt->bindParam(':password', $hashed_password);

        try {
            $stmt->execute();
            $message = "<span style='color: green;'>Đăng ký thành công! Vui lòng <a href='login.php'>đăng nhập</a>.</span>";
        } catch (PDOException $e) {
            // Lỗi 23000 là do vi phạm ràng buộc UNIQUE (trùng username)
            if ($e->getCode() == 23000) {
                $message = "Tên đăng nhập đã tồn tại!";
            } else {
                $message = "Có lỗi xảy ra: " . $e->getMessage();
            }
        }
    } else {
        $message = "Vui lòng điền đầy đủ thông tin!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Ký</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng Ký</h2>
        <form action="register.php" method="POST">
            <div class="form-group">
                <label for="username">Tên người dùng:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Đăng Ký</button>
        </form>
        <div class="message"><?php echo $message; ?></div>
        <a href="login.php" class="link">Đã có tài khoản? Đăng nhập ngay</a>
    </div>
</body>
</html>