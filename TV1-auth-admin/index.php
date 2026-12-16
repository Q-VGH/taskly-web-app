<?php
session_start();
include("../config/config.php"); 

// Kiểm tra session chuyển đến trang tương ứng
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        mysqli_close($con);
        header("Location: admin.php");
        exit();
    } else if ($_SESSION['role'] == 'user') {
        mysqli_close($con);
        header("Location: ../user.php");
        exit();
    }
}

$alert_message = "";

// Xử lý ĐĂNG KÝ tài khoản mới (mặc định role = 'user')
if (isset($_POST['btn_register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username == "" || $password == "") {
        $alert_message = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu!";
    } else {
        $sql_check = "SELECT * FROM `users` WHERE `username` = '$username'";
        $res_check = mysqli_query($con, $sql_check);

        if (mysqli_num_rows($res_check) > 0) {
            $alert_message = "Tên đăng nhập đã tồn tại, vui lòng chọn tên khác!";
        } else {
            $hashed_password = substr(md5($password), 5, 15);
            $sql_insert = "INSERT INTO `users` (`username`, `password`, `role`) VALUES ('$username', '$hashed_password', 'user')";

            if (mysqli_query($con, $sql_insert)) {
                $alert_message = "Đăng ký thành công!";
            } else {
                $alert_message = "Đăng ký thất bại, vui lòng thử lại!";
            }
        }
    }
}

// Xử lý ĐĂNG NHẬP và phân quyền
if (isset($_POST['btn_login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $hashed_password = substr(md5($password), 5, 15);

    $sql_login = "SELECT * FROM `users` WHERE `username` = '$username' AND `password` = '$hashed_password'";
    $res_login = mysqli_query($con, $sql_login);

    if (mysqli_num_rows($res_login) == 1) {
        $row = mysqli_fetch_array($res_login);
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['user_id'] = $row['id']; // [FIX TÍCH HỢP]: Lưu thêm user_id vào session để TV2, TV3, TV4 truy vấn theo user_id

        mysqli_close($con);
        if ($row['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: ../user.php");
        }
        exit();
    } else {
        $alert_message = "Sai tên đăng nhập hoặc mật khẩu!";
    }
}

mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ Taskly-Auth</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="landing-page">

    <!-------------------Header----------->
    <header class="site-header">
        <div class="logo">Taskly</div>
    </header>

    <!--------------Body------------->
    <main class="hero">
        <!-----------------Form Đăng nhập------------->
        <div id="loginForm" class="auth-card">
            <h2>Đăng nhập</h2>
            <form method="POST" action="index.php">
                <div class="form-group">
                    <label for="login_username">Tên đăng nhập</label>
                    <input type="text" id="login_username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="login_password">Mật khẩu</label>
                    <input type="password" id="login_password" name="password" required>
                </div>
                <button type="submit" name="btn_login" class="btn-submit">Đăng nhập</button>
            </form>
        </div>

        <!--------------Form Đăng ký--------------->
        <div id="registerForm" class="auth-card">
            <h2>Đăng ký tài khoản</h2>
            <form method="POST" action="index.php">
                <div class="form-group">
                    <label for="reg_username">Tên đăng nhập</label>
                    <input type="text" id="reg_username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="reg_password">Mật khẩu</label>
                    <input type="password" id="reg_password" name="password" required>
                </div>
                <button type="submit" name="btn_register" class="btn-submit">Đăng ký</button>
            </form>
        </div>
    </main>

    <!---------Footer--------->
    <footer class="site-footer">
        <p>BTL: Phát triển ứng dụng Web | Ứng dụng web quản lý kế hoạch cá nhân (Taskly) | Nhóm 08 </p>
        <p>Liên hệ: 0379429028 | 18 P. Viên, Đông Ngạc, Hà Nội 100000, Việt Nam </p>
        <p>&copy; 2026 Taskly</p>
    </footer>

    <!----------------Thông báo------------>
    <?php if ($alert_message != "") { ?>
    <script>
        alert("<?php echo $alert_message; ?>");
    </script>
    <?php } ?> 

</body>
</html>
