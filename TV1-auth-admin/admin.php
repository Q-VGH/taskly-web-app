<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}
include("../config/config.php"); 

$alert_message = "";
$reload_clean = false;

// ---------------------1. THÊM TÀI KHOẢN (CREATE)------------------------
if (isset($_POST['btn_add'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username == "" || $password == "") {
        $alert_message = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu!";
    } else {
        $sql_check = "SELECT * FROM `users` WHERE `username` = '$username'";
        $res_check = mysqli_query($con, $sql_check);

        if (mysqli_num_rows($res_check) > 0) {
            $alert_message = "Tên đăng nhập đã tồn tại!";
        } else {
            $hashed_password = substr(md5($password), 5, 15);
            $sql_add = "INSERT INTO `users` (`username`, `password`, `role`) VALUES ('$username', '$hashed_password', 'user')";

            if (mysqli_query($con, $sql_add)) {
                $alert_message = "Thêm tài khoản thành công!";
            } else {
                $alert_message = "Thêm tài khoản thất bại!";
            }
        }
    }
}

// --------------------2. SỬA TÀI KHOẢN (UPDATE)-----------------------
if (isset($_POST['btn_edit'])) {
    $edit_id = (int)$_POST['edit_id'];
    $edit_username = trim($_POST['edit_username']);
    $edit_password = $_POST['edit_password'];

    if ($edit_username == "") {
        $alert_message = "Tên đăng nhập không được để trống!";
    } else {
        $sql_check = "SELECT * FROM `users` WHERE `username` = '$edit_username' AND `id` != $edit_id";
        $res_check = mysqli_query($con, $sql_check);

        if (mysqli_num_rows($res_check) > 0) {
            $alert_message = "Tên đăng nhập đã tồn tại ở tài khoản khác!";
        } else {
            $sql_old = "SELECT * FROM `users` WHERE `id` = $edit_id";
            $res_old = mysqli_query($con, $sql_old);
            $old_row = mysqli_fetch_array($res_old);

            if ($edit_password == "") {
                $sql_update = "UPDATE `users` SET `username` = '$edit_username' WHERE `id` = $edit_id";
            } else {
                $hashed_password = substr(md5($edit_password), 5, 15);
                $sql_update = "UPDATE `users` SET `username` = '$edit_username', `password` = '$hashed_password' WHERE `id` = $edit_id";
            }

            if (mysqli_query($con, $sql_update)) {
                if ($old_row && $old_row['username'] == $_SESSION['username']) {
                    $_SESSION['username'] = $edit_username;
                }
                $alert_message = "Cập nhật tài khoản thành công!";
            } else {
                $alert_message = "Cập nhật tài khoản thất bại!";
            }
        }
    }
}

// ------------------3. XÓA TÀI KHOẢN (DELETE)-----------------
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    $sql_target = "SELECT * FROM `users` WHERE `id` = $delete_id";
    $res_target = mysqli_query($con, $sql_target);

    if (mysqli_num_rows($res_target) == 1) {
        $target = mysqli_fetch_array($res_target);
        if ($target['username'] == $_SESSION['username']) {
            $alert_message = "Không thể xóa tài khoản admin đang đăng nhập!";
            $reload_clean = true;
        } else {
            $sql_delete = "DELETE FROM `users` WHERE `id` = $delete_id";
            if (mysqli_query($con, $sql_delete)) {
                $alert_message = "Xóa tài khoản thành công!";
                $reload_clean = true;
            } else {
                $alert_message = "Xóa tài khoản thất bại!";
            }
        }
    }
}

// --------------4. LẤY DANH SÁCH TÀI KHOẢN (READ)-------------------
$sql_list = "SELECT * FROM `users` ORDER BY `created_at` DESC, `id` DESC";
$res_list = mysqli_query($con, $sql_list);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý tài khoản - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="center-page">

    <!--------------------KHUNG CHÍNH--------------->
    <div class="admin-card">
        <div class="admin-header">
            <div>
                <h1>Quản lý tài khoản</h1>
                <p class="admin-welcome">Xin chào, <strong><?php echo $_SESSION['username']; ?></strong></p>
            </div>
            <a href="../logout.php" class="btn-logout">Đăng xuất</a>
        </div>

        <div class="admin-body">

            <!-------------------Form thêm tài khoản------------------>
            <div id="addFormBox" class="crud-box">
                <h3>Thêm tài khoản mới</h3>
                <form method="POST" action="admin.php" class="inline-form">
                    <input type="text" name="username" placeholder="Nhập username" required>
                    <input type="password" name="password" placeholder="Nhập mật khẩu" required>
                    <button type="submit" name="btn_add" class="btn-primary">Thêm</button>
                </form>
            </div>

            <!-----------------------Form sửa tài khoản----------------------->
            <div id="editFormBox" class="crud-box crud-box-edit" style="display: none;">
                <h3>Sửa thông tin tài khoản</h3>
                <form method="POST" action="admin.php" class="inline-form">
                    <input type="hidden" id="edit_id" name="edit_id">
                    <input type="text" id="edit_username" name="edit_username" placeholder="Username mới" required>
                    <input type="password" id="edit_password" name="edit_password" placeholder="Mật khẩu mới (để trống nếu giữ nguyên)">
                    <button type="submit" name="btn_edit" class="btn-success">Xong</button>
                    <button type="button" class="btn-cancel" onclick="closeEditForm()">Hủy</button>
                </form>
            </div>

            <!---------------------Form xem danh sách tài khoản---------------------->
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Password (đã băm)</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    <?php if (mysqli_num_rows($res_list) > 0) { ?>
                        <?php while ($row = mysqli_fetch_array($res_list)) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td><code><?php echo $row['password']; ?></code></td>
                                <td><?php echo $row['created_at']; ?></td>
                                <td>
                                    <button type="button" class="btn-action btn-edit" onclick="openEditForm(<?php echo $row['id']; ?>, '<?php echo $row['username']; ?>')">Sửa</button>
                                    <a href="admin.php?delete_id=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?');">Xóa</a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="empty-row">Chưa có tài khoản nào.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!--------------Đóng mở form sửa--------->
    <script>
        function openEditForm(id, username) {
            document.getElementById("addFormBox").style.display = "none";
            document.getElementById("editFormBox").style.display = "block";
            document.getElementById("edit_id").value = id;
            document.getElementById("edit_username").value = username;
            document.getElementById("edit_password").value = "";
            document.getElementById("edit_username").focus();
        }

        function closeEditForm() {
            document.getElementById("editFormBox").style.display = "none";
            document.getElementById("addFormBox").style.display = "block";
        }
    </script>

    <!-------Thông báo---->
    <?php if ($alert_message != "") { ?>
    <script>
        alert("<?php echo $alert_message; ?>");
        <?php if ($reload_clean) { ?>
        window.location.href = "admin.php";
        <?php } ?>
    </script>
    <?php } ?>

</body>
</html>
<?php

mysqli_close($con);
?>
