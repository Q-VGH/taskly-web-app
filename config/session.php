<?php
// Thiết lập múi giờ Việt Nam cho toàn bộ hàm ngày/giờ của PHP
date_default_timezone_set('Asia/Ho_Chi_Minh');
// [FIX TÍCH HỢP]: Cầu nối config/session.php cung cấp session_start() an toàn và các hàm kiểm tra phiên cho TV2, TV3, TV4
if (session_status() == PHP_SESSION_NONE) { // [FIX TÍCH HỢP]: Chỉ gọi session_start() nếu phiên chưa được khởi tạo (tránh lỗi trùng với user.php)
    session_start(); // [FIX TÍCH HỢP]: Khởi tạo session khi các file xử lý/AJAX của TV2, TV3, TV4 chạy độc lập
}

if (!function_exists('is_logged_in')) { // [FIX TÍCH HỢP]: Tránh lỗi khai báo trùng hàm nếu file được include nhiều lần
    function is_logged_in() { // [FIX TÍCH HỢP]: Kiểm tra đã đăng nhập đầy đủ username, role và user_id
        return isset($_SESSION['username']) && isset($_SESSION['role']) && isset($_SESSION['user_id']); // [FIX TÍCH HỢP]: Trả về trạng thái đăng nhập hiện tại
    }
}

if (!function_exists('require_user')) { // [FIX TÍCH HỢP]: Bảo vệ các file action/view của TV2, TV3, TV4 chỉ cho phép role 'user'
    function require_user($redirect_url = '../TV1-auth-admin/index.php') { // [FIX TÍCH HỢP]: Chuyển hướng về trang đăng nhập nếu chưa hợp lệ
        if (!is_logged_in() || $_SESSION['role'] != 'user') { // [FIX TÍCH HỢP]: Kiểm tra quyền truy cập của user
            if (!headers_sent()) { // [FIX TÍCH HỢP]: Nếu chưa xuất HTML thì dùng header()
                header("Location: " . $redirect_url); // [FIX TÍCH HỢP]: Chuyển hướng HTTP về trang đăng nhập
            } else { // [FIX TÍCH HỢP]: Nếu user.php đã xuất HTML trước đó thì chuyển hướng bằng JS để tránh lỗi Headers already sent
                echo "<script>window.location.href='TV1-auth-admin/index.php';</script>"; // [FIX TÍCH HỢP]: Chuyển hướng bằng JavaScript
            }
            exit(); // [FIX TÍCH HỢP]: Dừng thực thi script ngay sau khi chuyển hướng
        }
    }
}

if (!function_exists('set_flash')) { // [FIX TÍCH HỢP]: Lưu thông báo ngắn vào session để hiển thị bằng alert() trên user.php
    function set_flash($message) { // [FIX TÍCH HỢP]: Ghi nhận thông báo lỗi/cảnh báo từ TV2, TV3
        $_SESSION['flash_message'] = $message; // [FIX TÍCH HỢP]: Lưu nội dung vào $_SESSION['flash_message']
    }
}
?>
