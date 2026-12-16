<?php
/**
 * Tệp: TV2-tasks/tasks_action.php
 * Người phụ trách: Nguyễn Minh Hào (TV2)
 * Chức năng: Xử lý Thêm, Sửa, Xóa, Ghim và Hoàn thành nhiệm vụ (Phần C.2.1).
 */

include_once __DIR__ . '/../config/config.php'; // [FIX TÍCH HỢP]: Đổi đường dẫn sang config/config.php
require_once __DIR__ . '/../config/session.php';

require_user('../index.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user.php?tab=tasks'); // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=tasks
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$action = '';
$id = 0;
$description = '';
$page = 1;

if (isset($_POST['action'])) {
    $action = $_POST['action'];
}
if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];
}
if (isset($_POST['description'])) {
    $description = trim($_POST['description']);
}
if (isset($_POST['page'])) {
    $page = max(1, (int) $_POST['page']);
}

// Xử lý xong thì quay lại đúng trang đang xem
$redirect_url = '../user.php?tab=tasks'; // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=tasks
if ($page > 1) {
    $redirect_url = $redirect_url . '&page=' . $page;
}

// Thêm nhiệm vụ
if ($action === 'add') {
    if ($description === '') {
        set_flash('Vui lòng nhập nội dung mô tả nhiệm vụ!');
    } elseif (mb_strlen($description, 'UTF-8') > 255) {
        set_flash('Mô tả nhiệm vụ không được vượt quá 255 ký tự!');
    } else {
        $sql = 'INSERT INTO tasks (user_id, description) VALUES (?, ?)';
        $stmt = mysqli_prepare($con, $sql); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        mysqli_stmt_bind_param($stmt, 'is', $user_id, $description);
        if (!mysqli_stmt_execute($stmt)) {
            set_flash('Không thể thêm nhiệm vụ, vui lòng thử lại!');
        }
        mysqli_stmt_close($stmt);
    }

    header('Location: ../user.php?tab=tasks'); // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=tasks
    exit;
}

// Sửa nhiệm vụ (không cho sửa nếu đã hoàn thành)
if ($action === 'edit') {
    if ($id <= 0 || $description === '') {
        set_flash('Nội dung nhiệm vụ không được để trống!');
    } elseif (mb_strlen($description, 'UTF-8') > 255) {
        set_flash('Mô tả nhiệm vụ không được vượt quá 255 ký tự!');
    } else {
        // Kiểm tra nhiệm vụ có thuộc user đang đăng nhập không
        $sql = 'SELECT is_completed FROM tasks WHERE id = ? AND user_id = ? LIMIT 1';
        $stmt = mysqli_prepare($con, $sql); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        mysqli_stmt_bind_param($stmt, 'ii', $id, $user_id);
        mysqli_stmt_execute($stmt);
        $task = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if (!$task) {
            set_flash('Không tìm thấy nhiệm vụ!');
        } elseif ((int) $task['is_completed'] === 1) {
            set_flash('Nhiệm vụ đã hoàn thành không thể chỉnh sửa!');
        } else {
            $sql = 'UPDATE tasks SET description = ? WHERE id = ? AND user_id = ? AND is_completed = 0';
            $stmt = mysqli_prepare($con, $sql); // [FIX TÍCH HỢP]: Đổi $conn sang $con
            mysqli_stmt_bind_param($stmt, 'sii', $description, $id, $user_id);
            if (!mysqli_stmt_execute($stmt)) {
                set_flash('Không thể cập nhật nhiệm vụ!');
            }
            mysqli_stmt_close($stmt);
        }
    }

    header('Location: ' . $redirect_url);
    exit;
}

// Hoàn thành / bỏ hoàn thành (đảo giá trị 0 và 1)
if ($action === 'toggle_complete') {
    if ($id > 0) {
        $sql = 'UPDATE tasks SET is_completed = 1 - is_completed WHERE id = ? AND user_id = ?';
        $stmt = mysqli_prepare($con, $sql); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        mysqli_stmt_bind_param($stmt, 'ii', $id, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: ' . $redirect_url);
    exit;
}

// Ghim / bỏ ghim (đảo giá trị 0 và 1)
if ($action === 'toggle_pin') {
    if ($id > 0) {
        $sql = 'UPDATE tasks SET is_pinned = 1 - is_pinned WHERE id = ? AND user_id = ?';
        $stmt = mysqli_prepare($con, $sql); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        mysqli_stmt_bind_param($stmt, 'ii', $id, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: ' . $redirect_url);
    exit;
}

// Xóa nhiệm vụ (xóa được cả khi đã hoàn thành)
if ($action === 'delete') {
    if ($id > 0) {
        $sql = 'DELETE FROM tasks WHERE id = ? AND user_id = ?';
        $stmt = mysqli_prepare($con, $sql); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        mysqli_stmt_bind_param($stmt, 'ii', $id, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: ' . $redirect_url);
    exit;
}

header('Location: ' . $redirect_url);
exit;
?>
