<?php
if (session_status() == PHP_SESSION_NONE) { // [FIX TÍCH HỢP]: Tránh gọi trùng session_start() nếu đã khởi tạo
    session_start(); // [FIX TÍCH HỢP]: Khởi tạo session
}

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'user') {
    header("Location: TV1-auth-admin/index.php");
    exit();
}

if (!isset($_SESSION['user_id'])) { // [FIX TÍCH HỢP]: Đảm bảo có user_id trong session cho TV2, TV3, TV4
    header("Location: logout.php"); // [FIX TÍCH HỢP]: Làm sạch session cũ nếu thiếu user_id
    exit(); // [FIX TÍCH HỢP]: Dừng thực thi script
}

include_once("config/config.php"); // [FIX TÍCH HỢP]: Đổi đường dẫn sang config/config.php dùng chung biến $con
include_once("config/session.php"); // [FIX TÍCH HỢP]: Nạp các hàm kiểm tra phiên và flash cầu nối cho TV2, TV3, TV4

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'tasks';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý kế hoạch cá nhân</title>
    <link rel="stylesheet" href="style.css">
    <?php // [FIX TÍCH HỢP]: Nạp file CSS riêng theo từng tab để giữ nguyên giao diện của từng thành viên và tránh xung đột chéo ?>
    <?php if ($tab == 'habits') { ?>
        <link rel="stylesheet" href="TV3-habits/habits.css"> <!-- [FIX TÍCH HỢP]: CSS riêng của TV3-habits -->
    <?php } else if ($tab == 'journals') { ?>
        <link rel="stylesheet" href="TV4-journals/journals.css"> <!-- [FIX TÍCH HỢP]: CSS riêng của TV4-journals -->
    <?php } else { ?>
        <link rel="stylesheet" href="TV2-tasks/tasks.css"> <!-- [FIX TÍCH HỢP]: CSS riêng của TV2-tasks -->
    <?php } ?>
</head>
<body class="user-page">

    <!-- C.1: Header -->
    <header class="site-header">
        <div class="header-left">
            <div class="logo">Taskly</div>
            <span class="user-greeting">Xin chào <?php echo $_SESSION['username']; ?>!</span>
        </div>
        <nav class="header-nav">
            <a href="user.php?tab=tasks" class="nav-btn <?php if ($tab != 'habits' && $tab != 'journals') echo 'active'; ?>">Nhiệm vụ</a>
            <a href="user.php?tab=habits" class="nav-btn <?php if ($tab == 'habits') echo 'active'; ?>">Thói quen</a>
            <a href="user.php?tab=journals" class="nav-btn <?php if ($tab == 'journals') echo 'active'; ?>">Nhật ký</a>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </nav>
    </header>

    <!-- C.2: Body thay đổi theo tab bằng $_GET['tab'] -->
    <main class="user-main">
        <!-- [FIX TÍCH HỢP]: Bọc vùng include() trong khung giới hạn chiều rộng chống tràn ngang ra ngoài <main> -->
        <div style="max-width: 100%; overflow-x: auto;">
        <?php
        if ($tab == 'habits') {
            include("TV3-habits/habits_view.php"); // [FIX TÍCH HỢP]: Trỏ đúng file đầu vào của TV3-habits
        } else if ($tab == 'journals') {
            include("TV4-journals/journals_action.php"); // [FIX TÍCH HỢP]: Trỏ đúng file đầu vào của TV4-journals
        } else {
            include("TV2-tasks/tasks_view.php"); // [FIX TÍCH HỢP]: Trỏ đúng file đầu vào của TV2-tasks
        }
        ?>
        </div>
    </main>

    <!-- C.3: Footer -->
    <footer class="site-footer">
        <p>BTL: Phát triển ứng dụng Web | Ứng dụng web quản lý kế hoạch cá nhân (Taskly) | Nhóm 08 </p>
        <p>Liên hệ: 0379429028 | 18 P. Viên, Đông Ngạc, Hà Nội 100000, Việt Nam </p>
        <p>&copy; 2026 Taskly</p>
    </footer>

    <?php // [FIX TÍCH HỢP]: Hiển thị thông báo flash từ TV2, TV3 bằng alert() cơ bản ?>
    <?php if (isset($_SESSION['flash_message']) && $_SESSION['flash_message'] != '') { ?>
    <script>
        alert("<?php echo $_SESSION['flash_message']; // [FIX TÍCH HỢP]: In thông báo lỗi/cảnh báo ?>");
    </script>
    <?php unset($_SESSION['flash_message']); // [FIX TÍCH HỢP]: Xóa flash sau khi hiển thị ?>
    <?php } ?>

</body>
</html>
<?php
mysqli_close($con); // [FIX TÍCH HỢP]: Đóng kết nối CSDL ở cuối trang user.php
?>