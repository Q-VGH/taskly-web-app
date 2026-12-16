<?php
/**
 * Tệp: TV2-tasks/tasks_search.php
 * Người phụ trách: Nguyễn Minh Hào (TV2)
 * Chức năng: Hiển thị danh sách nhiệm vụ + phân trang (10 nhiệm vụ/trang).
 * File này được tasks_view.php include và cũng được gọi bằng AJAX khi tìm kiếm.
 */

include_once __DIR__ . '/../config/config.php'; // [FIX TÍCH HỢP]: Đổi đường dẫn sang config/config.php
require_once __DIR__ . '/../config/session.php';

if (!is_logged_in() || $_SESSION['role'] !== 'user') {
    http_response_code(403);
    exit('Vui lòng đăng nhập lại.');
}

$user_id = (int) $_SESSION['user_id'];
$keyword = '';
$page = 1;

if (isset($_GET['keyword'])) {
    $keyword = trim($_GET['keyword']);
}
if (isset($_GET['page'])) {
    $page = max(1, (int) $_GET['page']);
}

$limit = 10;
$search_like = '%' . $keyword . '%';

// Đếm tổng số nhiệm vụ để chia trang
$count_sql = 'SELECT COUNT(*) AS total FROM tasks WHERE user_id = ? AND description LIKE ?';
$count_stmt = mysqli_prepare($con, $count_sql); // [FIX TÍCH HỢP]: Đổi $conn sang $con
mysqli_stmt_bind_param($count_stmt, 'is', $user_id, $search_like);
mysqli_stmt_execute($count_stmt);
$count_row = mysqli_fetch_assoc(mysqli_stmt_get_result($count_stmt));
$total_records = (int) $count_row['total'];
mysqli_stmt_close($count_stmt);

$total_pages = max(1, (int) ceil($total_records / $limit));
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = ($page - 1) * $limit;

// Lấy danh sách: nhiệm vụ ghim lên đầu, còn lại mới nhất trước
$sql = 'SELECT id, description, is_completed, is_pinned, created_at
        FROM tasks
        WHERE user_id = ? AND description LIKE ?
        ORDER BY is_pinned DESC, created_at DESC, id DESC
        LIMIT ? OFFSET ?';
$stmt = mysqli_prepare($con, $sql); // [FIX TÍCH HỢP]: Đổi $conn sang $con
mysqli_stmt_bind_param($stmt, 'isii', $user_id, $search_like, $limit, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<?php if (mysqli_num_rows($result) === 0): ?>
    <?php if ($keyword === ''): ?>
        <div class="empty-state">Bạn chưa có nhiệm vụ nào. Hãy thêm nhiệm vụ đầu tiên ở phía trên!</div>
    <?php else: ?>
        <div class="empty-state">Không tìm thấy nhiệm vụ nào phù hợp.</div>
    <?php endif; ?>
<?php else: ?>
    <ul class="tasks-list">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php
            $tid = (int) $row['id'];
            $is_completed = ((int) $row['is_completed'] === 1);
            $is_pinned = ((int) $row['is_pinned'] === 1);
            $desc = htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8');
            ?>
            <li class="task-item <?php echo $is_pinned ? 'is-pinned' : ''; ?>">
                <div class="task-left">
                    <!-- Nút tròn: hoàn thành / bỏ hoàn thành -->
                    <form action="TV2-tasks/tasks_action.php" method="POST">
                        <input type="hidden" name="action" value="toggle_complete">
                        <input type="hidden" name="id" value="<?php echo $tid; ?>">
                        <input type="hidden" name="page" value="<?php echo $page; ?>">
                        <button type="submit" class="task-check-btn <?php echo $is_completed ? 'is-done' : ''; ?>" title="<?php echo $is_completed ? 'Bỏ hoàn thành' : 'Đánh dấu hoàn thành'; ?>">
                            <?php echo $is_completed ? '&#10003;' : ''; ?>
                        </button>
                    </form>

                    <div class="task-body">
                        <div id="task-display-<?php echo $tid; ?>">
                            <div class="task-desc <?php echo $is_completed ? 'is-done' : ''; ?>"><?php echo $desc; ?></div>
                            <div class="task-date">Ngày tạo: <?php echo date('d/m/Y', strtotime($row['created_at'])); ?></div>
                        </div>

                        <!-- Form sửa trực tiếp, chỉ có khi chưa hoàn thành -->
                        <?php if (!$is_completed): ?>
                            <form id="task-edit-<?php echo $tid; ?>" action="TV2-tasks/tasks_action.php" method="POST" class="task-edit-form" style="display: none;">
                                <input type="hidden" name="action" value="edit">
                                <input type="hidden" name="id" value="<?php echo $tid; ?>">
                                <input type="hidden" name="page" value="<?php echo $page; ?>">
                                <input type="text" name="description" class="form-control" maxlength="255" required value="<?php echo $desc; ?>">
                                <button type="submit" class="btn btn-primary btn-sm">Lưu</button>
                                <button type="button" class="btn btn-outline btn-sm" onclick="toggleEditTask(<?php echo $tid; ?>)">Hủy</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="task-actions">
                    <form action="TV2-tasks/tasks_action.php" method="POST">
                        <input type="hidden" name="action" value="toggle_pin">
                        <input type="hidden" name="id" value="<?php echo $tid; ?>">
                        <input type="hidden" name="page" value="<?php echo $page; ?>">
                        <button type="submit" class="btn btn-soft btn-sm task-pin-btn <?php echo $is_pinned ? 'is-pinned' : ''; ?>">
                            <?php echo $is_pinned ? 'Bỏ ghim' : 'Ghim'; ?>
                        </button>
                    </form>

                    <?php if (!$is_completed): ?>
                        <button type="button" class="btn btn-soft btn-sm" onclick="toggleEditTask(<?php echo $tid; ?>)">Sửa</button>
                    <?php endif; ?>

                    <form action="TV2-tasks/tasks_action.php" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa nhiệm vụ này?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $tid; ?>">
                        <input type="hidden" name="page" value="<?php echo $page; ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </div>
            </li>
        <?php endwhile; ?>
    </ul>
<?php endif; ?>

<?php mysqli_stmt_close($stmt); ?>

<!-- Phân trang -->
<?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
            <?php
            $page_url = 'user.php?tab=tasks&page=' . $p; // [FIX TÍCH HỢP]: Đổi link phân trang từ dashboard.php sang user.php?tab=tasks
            if ($keyword !== '') {
                $page_url = $page_url . '&keyword=' . urlencode($keyword);
            }
            ?>
            <a href="<?php echo htmlspecialchars($page_url, ENT_QUOTES, 'UTF-8'); ?>" class="page-link <?php echo ($p === $page) ? 'active' : ''; ?>"><?php echo $p; ?></a>
        <?php endfor; ?>
    </div>
<?php endif; ?>
