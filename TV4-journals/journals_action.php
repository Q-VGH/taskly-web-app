<?php
    include_once __DIR__.'/../config/config.php'; // [FIX TÍCH HỢP]: Đổi đường dẫn sang config/config.php
    require_once __DIR__.'/../config/session.php';
    require_user('../index.php');

    $user_id = (int) $_SESSION['user_id'];

    #THÊM - SỬA - XÓA
    if (isset($_POST['btnAdd']) || isset($_POST['btnEdit']) || isset($_POST['btnDelete'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $keyword = trim($_POST['keyword'] ?? '');
        $hople = $title != '' && $content != '' && mb_strlen($title, 'UTF-8') <= 255;

        # xử lý dấu nháy trước khi đưa vào câu SQL
        $title = mysqli_real_escape_string($con, $title); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        $content = mysqli_real_escape_string($con, $content); // [FIX TÍCH HỢP]: Đổi $conn sang $con

        if (isset($_POST['btnAdd']) && $hople) {
            mysqli_query($con, "INSERT INTO journals (user_id, title, content) VALUES ($user_id, '$title', '$content')"); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        }
        if (isset($_POST['btnEdit']) && $hople) {
            mysqli_query($con, "UPDATE journals SET title = '$title', content = '$content' WHERE id = $id AND user_id = $user_id"); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        }
        if (isset($_POST['btnDelete'])) {
            mysqli_query($con, "DELETE FROM journals WHERE id = $id AND user_id = $user_id"); // [FIX TÍCH HỢP]: Đổi $conn sang $con
        }

        $url = '../user.php?tab=journals'; // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=journals
        if ($keyword != '') {
            $url .= '&keyword='.urlencode($keyword);
        }
        if (!headers_sent()) { // [FIX TÍCH HỢP]: Kiểm tra header tránh lỗi Headers already sent
            header('Location: '.$url);
        } else { // [FIX TÍCH HỢP]: Chuyển hướng bằng JS nếu HTML đã được xuất trước đó
            echo "<script>window.location.href='user.php?tab=journals" . ($keyword != '' ? "&keyword=" . urlencode($keyword) : "") . "';</script>"; // [FIX TÍCH HỢP]: Giữ nguyên tab=journals
        }
        exit;
    }

    $keyword = trim($_GET['keyword'] ?? '');
    $view_id = (int) ($_GET['view'] ?? 0);
    $edit_id = (int) ($_GET['edit'] ?? 0);
    $delete_id = (int) ($_GET['delete'] ?? 0);

    $link = 'user.php?tab=journals'; // [FIX TÍCH HỢP]: Đổi đường dẫn chức năng từ dashboard.php sang user.php?tab=journals
    if ($keyword != '') {
        $link .= '&amp;keyword='.urlencode($keyword);
    }
    $safe_keyword = htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8');

    #IN DANH SÁCH
    $result = mysqli_query($con, "SELECT * FROM journals WHERE user_id = $user_id ORDER BY created_at DESC"); // [FIX TÍCH HỢP]: Đổi $conn sang $con
    $rows = '';

    while ($row = mysqli_fetch_assoc($result)) {
        
        #nếu không tìm thấy trang nhật kí có keyword thì bỏ qua
        if ($keyword != '' && mb_stripos($row['title'], $keyword, 0, 'UTF-8') === false) {
            continue;
        }

        $id = (int) $row['id'];
        $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
        $content = htmlspecialchars($row['content'], ENT_QUOTES, 'UTF-8');
        $date = date('d/m/Y', strtotime($row['created_at']));

        # phần đầu và ô ẩn dùng chung cho Sửa và Xóa
        $header = "<span class='journal-date'>Ngày tạo: $date</span></div>";
        $form = "
            <form action='TV4-journals/journals_action.php' method='POST'>
            <input type='hidden' name='id' value='$id'>
            <input type='hidden' name='keyword' value='$safe_keyword'>
            ";

        #thông tin thẻ nhật kí
        $rows .= "
        <li class='journal-entry'>
            <div class='journal-item' id='journal-$id'>
                <div class='journal-item-body'>
                    <a class='journal-title-btn' href='$link&amp;view=$id#journal-$id'>$title</a>
                    <div class='journal-date'>Ngày tạo: $date</div>
                </div>
            </div>
        ";

        #giao diện các thẻ xác nhận
        if ($id == $delete_id) {
            $rows .= "
            <div class='journal-detail-card' style = 'margin-top: 10px;'>
                <div class='journal-detail-header'><h3>Xác nhận xóa</h3>$header
                <p class='journal-confirm-text'>Bạn có chắc chắn muốn xóa nhật ký này?</p>
                $form
                    <div class='journal-modal-actions'>
                        <input type='submit' name='btnDelete' class='btn btn-primary' value='Xác nhận xóa'>
                        <a class='btn btn-outline' href='$link'>Hủy xóa</a>
                    </div>
                </form>
            </div>
            ";
        } elseif ($id == $edit_id) {
            $rows .= "
            <div class='journal-detail-card' style = 'margin-top: 10px;'>
                <div class='journal-detail-header'><h3>Sửa nhật ký</h3>$header
                $form
                    <div class='form-group'>
                        <label>Tiêu đề</label>
                        <input type='text' name='title' class='form-control' maxlength='255' value='$title' required>
                    </div>
                    <div class='form-group'>
                        <label>Nội dung mô tả</label>
                        <textarea name='content' class='form-control' required>$content</textarea>
                    </div>
                    <div class='journal-modal-actions'>
                        <input type='submit' name='btnEdit' class='btn btn-primary' value='Lưu'>
                        <a class='btn btn-outline' href='$link'>Hủy sửa</a>
                    </div>
                </form>
            </div>
            ";
        } elseif ($id == $view_id) {
            $noidung = nl2br($content);
            $rows .= "
            <div class='journal-detail-card' style = 'margin-top: 10px;'>
                <h3>$title</h3>
                <div class='journal-detail-content'>$noidung</div>
                <div class='journal-modal-actions'>
                    <a class='btn btn-soft' href='$link&amp;edit=$id'>Sửa</a>
                    <a class='btn btn-danger' href='$link&amp;delete=$id'>Xóa</a>
                    <a class='btn btn-outline' href='$link'>Đóng</a>
                </div>
            </div>
            ";
        }
        $rows .= '</li>';
    }

    #ĐƯA DỮ LIỆU VÀO GIAO DIỆN
    $empty = '';
    if ($rows == '') {
        $empty = "<div class='empty-state'>Bạn chưa có bài nhật ký nào.</div>";
    }
    $template = file_get_contents(__DIR__.'/journals_view.html');
    $template = str_replace(
        ['{{KEYWORD}}', '{{EMPTY_MESSAGE}}', '{{JOURNAL_ROWS}}'],
        [$safe_keyword, $empty, $rows],
        $template
    );
    echo $template;
?>