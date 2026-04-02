<?php
// welcome.php
session_start();

// Kiểm tra xem người dùng đã đăng nhập chưa, nếu chưa thì đẩy về trang login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Chào Mừng</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .welcome-box { text-align: center; width: 400px; }
        .logout-btn { background-color: #dc3545; margin-top: 20px; }
        .logout-btn:hover { background-color: #c82333; }
    </style>
</head>
<body>
    <div class="container welcome-box">
        <h2>Xin chào, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>Chào mừng bạn đã đến với hệ thống.</p>
        
        <form action="logout.php" method="POST">
            <button type="submit" class="logout-btn">Đăng Xuất</button>
        </form>
    </div>
</body>
</html>