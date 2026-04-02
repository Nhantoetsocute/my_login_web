<?php
// db.php
$host = 'localhost';
$dbname = 'my_website';
$username = 'root'; // Thay bằng username MySQL của bạn (thường là root)
$password = '';     // Thay bằng mật khẩu MySQL của bạn (MAMP trên Mac thường là 'root')

try {
    // Sử dụng PDO để kết nối an toàn hơn
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Thiết lập chế độ báo lỗi PDO
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}
?>