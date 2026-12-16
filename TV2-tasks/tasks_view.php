<?php
/**
 * Tệp: TV2-tasks/tasks_view.php
 * Người phụ trách: Nguyễn Minh Hào (TV2)
 * Chức năng: Giao diện quản lý nhiệm vụ (Thêm, Tìm kiếm, Danh sách, Phân trang).
 */

// Không cho truy cập trực tiếp, phải đi qua dashboard.php
if (!isset($con) || !is_logged_in() || $_SESSION['role'] !== 'user') { // [FIX TÍCH HỢP]: Dùng thống nhất biến $con từ config.php
    if (!headers_sent()) { // [FIX TÍCH HỢP]: Nếu truy cập trực tiếp chưa xuất HTML thì dùng header() sang user.php
        header('Location: ../user.php?tab=tasks'); // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=tasks
    } else { // [FIX TÍCH HỢP]: Nếu user.php đã xuất HTML thì dùng JS chuyển hướng tránh lỗi Headers already sent
        echo "<script>window.location.href='user.php?tab=tasks';</script>"; // [FIX TÍCH HỢP]: Chuyển hướng JS giữ đúng tab=tasks
    }
    exit;
}

$keyword = '';
if (isset($_GET['keyword'])) {
    $keyword = trim($_GET['keyword']);
}
?>

<section class="module-card">
    <h2 class="module-title">Quản lý nhiệm vụ (Tasks)</h2>

    <!-- Form thêm nhiệm vụ -->
    <form action="TV2-tasks/tasks_action.php" method="POST" class="tasks-add-form">
        <input type="hidden" name="action" value="add">
        <input type="text" name="description" class="form-control" maxlength="255" required placeholder="Nhập mô tả nhiệm vụ mới (tối đa 255 ký tự)...">
        <button type="submit" class="btn btn-primary">Thêm</button>
    </form>

    <!-- Ô tìm kiếm -->
    <div class="search-bar">
        <input type="text" id="tasks-search-input" class="form-control" value="<?php echo htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Tìm kiếm nhiệm vụ theo mô tả...">
    </div>

    <!-- Danh sách + phân trang (lấy từ tasks_search.php) -->
    <div id="tasks-list-area">
        <?php include __DIR__ . '/tasks_search.php'; ?>
    </div>
</section>

<script>
// Bật/tắt form sửa trực tiếp của một nhiệm vụ
function toggleEditTask(id) {
    var displayBox = document.getElementById('task-display-' + id);
    var editForm = document.getElementById('task-edit-' + id);

    if (editForm.style.display === 'none') {
        displayBox.style.display = 'none';
        editForm.style.display = 'flex';
    } else {
        displayBox.style.display = 'block';
        editForm.style.display = 'none';
    }
}

// Tìm kiếm trực tiếp bằng AJAX
var searchInput = document.getElementById('tasks-search-input');
var searchTimer = null;

searchInput.addEventListener('input', function () {
    clearTimeout(searchTimer);
    var keyword = this.value.trim();

    searchTimer = setTimeout(function () {
        fetch('TV2-tasks/tasks_search.php?keyword=' + encodeURIComponent(keyword))
            .then(function (response) {
                return response.text();
            })
            .then(function (html) {
                document.getElementById('tasks-list-area').innerHTML = html;
            })
            .catch(function (error) {
                console.error('Lỗi tìm kiếm nhiệm vụ:', error);
            });
    }, 200);
});
</script>
