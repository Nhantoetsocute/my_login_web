<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ Lập Trình Web</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="homepage-container">
        <div class="hero-section">
            <div class="icon-header">
                <i class="fas fa-code"></i>
            </div>
            <h1>Chào mừng đến với Hệ thống</h1>
            <p>Nền tảng quản lý tài khoản an toàn, nhanh chóng và bảo mật cao.</p>

            <div class="action-buttons">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <p class="greeting">Xin chào, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
                    <a href="welcome.php" class="btn btn-primary"><i class="fas fa-tachometer-alt"></i> Vào Bảng Điều Khiển</a>
                    <form action="logout.php" method="POST" style="display: inline-block; width: 100%; margin-top: 10px;">
                        <button type="submit" class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Đăng Xuất</button>
                    </form>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Đăng Nhập</a>
                    <a href="register.php" class="btn btn-secondary"><i class="fas fa-user-plus"></i> Đăng Ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>