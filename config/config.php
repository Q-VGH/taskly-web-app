<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "taskly_db";

$con = mysqli_connect($host, $user, $pass, $dbname);
if (!$con) {
    die("Kết nối Cơ sở dữ liệu không thành công: " .mysqli_connect_error());
}
mysqli_set_charset($con, "utf8mb4");
// [FIX TÍCH HỢP]: Đã chuyển config.php vào thư mục config/ (config/config.php) và dùng thống nhất biến $con
// Đồng bộ múi giờ MySQL theo giờ Việt Nam (+07:00)
mysqli_query($con, "SET time_zone = '+07:00'");
// $sql = "CREATE DATABASE IF NOT EXISTS `ql_user_web`
// CHARACTER SET utf8mb4
// COLLATE utf8mb4_unicode_ci";

// if (mysqli_query($con, $sql)) {
//     echo "Cơ sở dữ liệu 'ql_user_web' đã sẵn sàng!";
// } else {
//     echo "Lỗi khởi tạo CSDL:".mysqli_error($con);
//     }
// mysqli_close($con);

// $sql = "CREATE TABLE IF NOT EXISTS `users`(
//     `id` INT AUTO_INCREMENT PRIMARY KEY,
//     `username` VARCHAR(100) NOT NULL UNIQUE,
//     `password` VARCHAR(100) NOT NULL,
//     `role` VARCHAR(20) NOT NULL DEFAULT 'user',
//     `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP 
// )";

// if (mysqli_query($con, $sql)) {
// echo "Tạo bảng user thành công";
// } else {
// echo "Tạo bảng user thất bại". mysqli_error($sql);
// }

// ---------------TẠO TÀI KHOẢN ADMIN DUY NHẤT------------
// $admin_username = "admin";
// $admin_password = substr(md5("admin123"), 5, 15);
// $admin_role = "admin";

// $sql_admin = "INSERT INTO `users` (`username`, `password`, `role`) VALUES ('$admin_username', '$admin_password', '$admin_role')";

// if (mysqli_query($con, $sql_admin)) {
//     echo "Tạo tài khoản admin thành công!";
// } else {
//     echo "Tạo tài khoản admin thất bại: " . mysqli_error($con);
// }

// Giữ kết nối $con mở để các file khác include("config.php") dùng được; chỉ đóng bằng mysqli_close($con) ở cuối mỗi file trang
// mysqli_close($con);
?>