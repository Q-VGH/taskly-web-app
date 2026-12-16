<?php
include_once(__DIR__ . "/../config/config.php"); // [FIX TÍCH HỢP]: Đổi đường dẫn sang config/config.php
include("../config/session.php");

require_user('../index.php');

if (!isset($_POST['description'])) {
    mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    header('Location: ../user.php?tab=habits'); // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=habits
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$description = trim($_POST['description']);

if ($description == '') {
    set_flash('Vui lòng nhập mô tả thói quen!');
    mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    header('Location: ../user.php?tab=habits'); // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=habits
    exit;
}

if (strlen($description) > 255) {
    set_flash('Mô tả thói quen không được vượt quá 255 ký tự!');
    mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    header('Location: ../user.php?tab=habits'); // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=habits
    exit;
}

$description_sql = mysqli_real_escape_string($con, $description); // [FIX TÍCH HỢP]: Đổi $conn sang $con
$sql = "INSERT INTO habits (user_id, description, streak, last_checked_date) VALUES ($user_id, '$description_sql', 0, NULL)";
if (!mysqli_query($con, $sql)) { // [FIX TÍCH HỢP]: Đổi $conn sang $con
    set_flash('Không thể thêm thói quen, vui lòng thử lại!');
}

mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
unset($sql, $description, $description_sql);
header('Location: ../user.php?tab=habits'); // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=habits
exit;
