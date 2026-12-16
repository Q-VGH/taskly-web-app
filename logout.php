<?php
/*
 * =========================================================================
 * [BƯỚC 10 - XỬ LÝ ĐĂNG XUẤT (logout.php)]
 * (Bước tiếp theo: Bước 11 sang file admin.php để xây dựng trang quản trị CRUD)
 *
 * - Cần viết gì:
 *   + Hàm session_start() ở đầu file (tuyệt đối không có ký tự/khoảng trắng trước thẻ <?php).
 *   + Hàm session_unset() và session_destroy().
 *   + Hàm header("Location: TV1-auth-admin/index.php"); và exit();.
 *
 * - Cách hoạt động:
 *   + File logout.php là file xử lý thuần PHP (không có giao diện HTML), được gọi khi người dùng bấm nút "Đăng xuất" ở user.php (Bước 9) hoặc admin.php (Bước 12).
 *   + session_start() nạp lại phiên làm việc hiện tại để PHP biết cần hủy phiên nào.
 *   + session_unset() xóa toàn bộ các biến đã lưu trong $_SESSION (như $_SESSION['username'], $_SESSION['role']).
 *   + session_destroy() hủy hẳn phiên làm việc đó trên máy chủ.
 *   + Cuối cùng, header("Location: index.php") đẩy trình duyệt quay về trang chủ (lúc này $_SESSION đã trống nên index.php không tự chuyển vào trong nữa) và exit() kết thúc ngay script.
 * =========================================================================
 */
session_start();
session_unset();
session_destroy();
header("Location: TV1-auth-admin/index.php");
exit();
?>
