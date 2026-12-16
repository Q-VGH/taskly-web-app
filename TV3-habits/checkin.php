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

if ($id > 0) {
    $sql_select = "SELECT streak, last_checked_date, DATEDIFF('$today', last_checked_date) AS diff_days FROM habits WHERE id = $id AND user_id = $user_id LIMIT 1";
    $res_select = mysqli_query($con, $sql_select); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    $habit = ($res_select && mysqli_num_rows($res_select) > 0) ? mysqli_fetch_array($res_select) : null;

    if (!$habit) {
        set_flash('Không tìm thấy thói quen!');
        mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        unset($sql_select);
        header('Location: ' . $redirect_url);
        exit;
    }

    if ($habit['last_checked_date'] == $today) {
        set_flash('Thói quen này đã được điểm danh hôm nay rồi!');
        mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        unset($sql_select);
        header('Location: ' . $redirect_url);
        exit;
    }

    if ($habit['last_checked_date'] == '' || (int) $habit['diff_days'] >= 3) {
        $new_streak = 1;
    } else {
        $new_streak = (int) $habit['streak'] + 1;
    }

    $sql_update = "UPDATE habits SET streak = $new_streak, last_checked_date = '$today' WHERE id = $id AND user_id = $user_id";
    mysqli_query($con, $sql_update); // [FIX TÍCH HỢP]: Đổi $conn sang $con
}

mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
unset($sql_select, $sql_update);
header('Location: ' . $redirect_url);
exit;
