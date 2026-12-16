<?php
include_once(__DIR__ . "/../config/config.php"); // [FIX TÍCH HỢP]: Đổi đường dẫn sang config/config.php
include("../config/session.php");

require_user('../index.php');

$user_id = (int) $_SESSION['user_id'];
$today = date('Y-m-d');
$p = isset($_POST['p']) ? (int) $_POST['p'] : 1;
if ($p < 1) {
    $p = 1;
}
$q = isset($_POST['q']) ? trim($_POST['q']) : '';
$redirect_url = '../user.php?tab=habits' . ($p > 1 ? '&p=' . $p : '') . ($q != '' ? '&q=' . urlencode($q) : ''); // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=habits

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$description = isset($_POST['description']) ? trim($_POST['description']) : '';

if ($id <= 0 || $description == '') {
    set_flash('Mô tả thói quen không được để trống!');
    mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    header('Location: ' . $redirect_url);
    exit;
}

if (strlen($description) > 255) {
    set_flash('Mô tả thói quen không được vượt quá 255 ký tự!');
    mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    header('Location: ' . $redirect_url);
    exit;
}

$sql_check = "SELECT last_checked_date FROM habits WHERE id = $id AND user_id = $user_id LIMIT 1";
$res_check = mysqli_query($con, $sql_check); // [FIX TÍCH HỢP]: Đổi $conn sang $con
$habit = ($res_check && mysqli_num_rows($res_check) > 0) ? mysqli_fetch_array($res_check) : null;

if (!$habit) {
    set_flash('Không tìm thấy thói quen!');
    mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    unset($sql_check);
    header('Location: ' . $redirect_url);
    exit;
}

if ($habit['last_checked_date'] == $today) {
    set_flash('Thói quen đã điểm danh hôm nay không thể chỉnh sửa!');
    mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    unset($sql_check);
    header('Location: ' . $redirect_url);
    exit;
}

$description_sql = mysqli_real_escape_string($con, $description); // [FIX TÍCH HỢP]: Đổi $conn sang $con
$sql_update = "UPDATE habits SET description = '$description_sql' WHERE id = $id AND user_id = $user_id";
if (!mysqli_query($con, $sql_update)) { // [FIX TÍCH HỢP]: Đổi $conn sang $con
    set_flash('Không thể cập nhật thói quen, vui lòng thử lại!');
}

mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
unset($sql_check, $sql_update, $description, $description_sql);
header('Location: ' . $redirect_url);
exit;
