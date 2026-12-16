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

$delete_id = isset($_POST['delete_id']) ? (int) $_POST['delete_id'] : 0;

if ($delete_id > 0) {
    $sql_check = "SELECT last_checked_date FROM habits WHERE id = $delete_id AND user_id = $user_id LIMIT 1";
    $res_check = mysqli_query($con, $sql_check); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    $habit = ($res_check && mysqli_num_rows($res_check) > 0) ? mysqli_fetch_array($res_check) : null;

    if ($habit && $habit['last_checked_date'] == $today) {
        set_flash('Thói quen đã điểm danh hôm nay không thể xóa!');
        mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        unset($sql_check);
        header('Location: ' . $redirect_url);
        exit;
    }

    $sql_delete = "DELETE FROM habits WHERE id = $delete_id AND user_id = $user_id";
    if (!mysqli_query($con, $sql_delete)) { // [FIX TÍCH HỢP]: Đổi $conn sang $con
        set_flash('Không thể xóa thói quen, vui lòng thử lại!');
    }
}

mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
unset($sql_check, $sql_delete);
header('Location: ' . $redirect_url);
exit;
