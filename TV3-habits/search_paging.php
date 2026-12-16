<?php
$is_direct_request = !isset($con); // [FIX TÍCH HỢP]: Dùng thống nhất biến $con từ config.php
if ($is_direct_request) {
    include_once(__DIR__ . "/../config/config.php"); // [FIX TÍCH HỢP]: Đổi đường dẫn sang config/config.php
    include("../config/session.php");
}

if (!is_logged_in() || $_SESSION['role'] != 'user') {
    echo "Vui lòng đăng nhập lại.";
    if ($is_direct_request) {
        mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    }
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$today = date('Y-m-d');
$q = isset($_REQUEST['q']) ? trim($_REQUEST['q']) : '';
$q_sql = mysqli_real_escape_string($con, $q); // [FIX TÍCH HỢP]: Đổi $conn sang $con
$p = isset($_GET['p']) ? (int) $_GET['p'] : 1;
if ($p < 1) {
    $p = 1;
}
$edit_id = isset($_GET['edit_id']) ? (int) $_GET['edit_id'] : 0;
$ppage = 20;

$sql_reset = "UPDATE habits SET streak = 0 WHERE user_id = $user_id AND last_checked_date IS NOT NULL AND DATEDIFF('$today', last_checked_date) >= 3 AND streak > 0";
mysqli_query($con, $sql_reset); // [FIX TÍCH HỢP]: Đổi $conn sang $con

$sql_paging = "SELECT id FROM habits WHERE user_id = $user_id AND description LIKE '%$q_sql%'";
$result_paging = mysqli_query($con, $sql_paging); // [FIX TÍCH HỢP]: Đổi $conn sang $con
$total_records = $result_paging ? mysqli_num_rows($result_paging) : 0;
$total_page = ($total_records > 0) ? (int) ceil($total_records / $ppage) : 1;
if ($p > $total_page) {
    $p = $total_page;
}
$start = ($p - 1) * $ppage;

$sql = "SELECT id, description, streak, last_checked_date FROM habits WHERE user_id = $user_id AND description LIKE '%$q_sql%' ORDER BY created_at DESC, id DESC LIMIT $start, $ppage";
$result = mysqli_query($con, $sql); // [FIX TÍCH HỢP]: Đổi $conn sang $con

if (!$result || mysqli_num_rows($result) == 0) {
    if ($q != '') {
        echo '<div class="empty-state">Không tìm thấy thói quen nào phù hợp.</div>';
    } else {
        echo '<div class="empty-state">Bạn chưa có thói quen nào. Hãy tạo thói quen đầu tiên để bắt đầu tích lũy chuỗi ngày!</div>';
    }
} else {
?>
    <ul class="habits-list">
        <?php
        while ($row = mysqli_fetch_array($result)) {
            $hid = (int) $row['id'];
            $checked_today = ($row['last_checked_date'] == $today);
            $streak = (int) $row['streak'];
            $q_param = ($q != '') ? '&q=' . urlencode($q) : '';
            $cancel_url = 'user.php?tab=habits&p=' . $p . $q_param; // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=habits
            $edit_url = 'user.php?tab=habits&edit_id=' . $hid . '&p=' . $p . $q_param; // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=habits
        ?>
            <li class="habit-item">
                <div class="habit-left">
                    <form action="TV3-habits/checkin.php" method="POST" style="display: inline;">
                        <input type="hidden" name="id" value="<?php echo $hid; ?>">
                        <input type="hidden" name="p" value="<?php echo $p; ?>">
                        <input type="hidden" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit" class="habit-checkin-btn <?php echo $checked_today ? 'is-checked' : ''; ?>" <?php echo $checked_today ? 'disabled' : ''; ?> title="<?php echo $checked_today ? 'Đã điểm danh hôm nay' : 'Bấm để điểm danh hôm nay'; ?>">
                            <?php echo $checked_today ? '&#10003;' : ''; ?>
                        </button>
                    </form>

                    <div class="habit-body">
                        <?php if (!$checked_today && $edit_id == $hid) { ?>
                            <form action="TV3-habits/do_update.php" method="POST" class="habit-edit-form">
                                <input type="hidden" name="id" value="<?php echo $hid; ?>">
                                <input type="hidden" name="p" value="<?php echo $p; ?>">
                                <input type="hidden" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="text" name="description" class="form-control" maxlength="255" required value="<?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" name="btnSubmit" class="btn btn-primary btn-sm">Lưu</button>
                                <a href="<?php echo $cancel_url; ?>" class="btn btn-outline btn-sm">Hủy</a>
                            </form>
                        <?php } else { ?>
                            <div class="habit-desc <?php echo $checked_today ? 'is-checked' : ''; ?>">
                                <?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="habit-right">
                    <span class="habit-streak-badge">Chuỗi: <?php echo $streak; ?> ngày</span>

                    <?php if (!$checked_today) { ?>
                        <a href="<?php echo $edit_url; ?>" class="btn btn-soft btn-sm">Sửa</a>

                        <form action="TV3-habits/delete.php" method="POST" style="display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa thói quen này?');">
                            <input type="hidden" name="delete_id" value="<?php echo $hid; ?>">
                            <input type="hidden" name="p" value="<?php echo $p; ?>">
                            <input type="hidden" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    <?php } ?>
                </div>
            </li>
        <?php } ?>
    </ul>
<?php } ?>

<?php if ($total_page > 1) { ?>
    <div class="pagination">
        <?php
        for ($i = 1; $i <= $total_page; $i++) {
            $page_url = 'user.php?tab=habits&p=' . $i; // [FIX TÍCH HỢP]: Đổi link phân trang từ dashboard.php sang user.php?tab=habits
            if ($q != '') {
                $page_url .= '&q=' . urlencode($q);
            }
        ?>
            <a href="<?php echo $page_url; ?>" class="page-link <?php echo ($i == $p) ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php } ?>
    </div>
<?php } ?>

<?php
unset($sql, $sql_paging, $sql_reset, $q_sql);
if ($is_direct_request) {
    mysqli_close($con); // [FIX TÍCH HỢP]: Đổi $conn sang $con
}
?>
