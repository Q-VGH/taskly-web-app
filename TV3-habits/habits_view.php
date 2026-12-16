<?php
if (!isset($con) || !is_logged_in() || $_SESSION['role'] != 'user') { // [FIX TÍCH HỢP]: Dùng thống nhất biến $con từ config.php
    if (!headers_sent()) { // [FIX TÍCH HỢP]: Nếu truy cập trực tiếp chưa xuất HTML thì dùng header() sang user.php
        header('Location: ../user.php?tab=habits'); // [FIX TÍCH HỢP]: Đổi dashboard.php sang user.php?tab=habits
    } else { // [FIX TÍCH HỢP]: Nếu user.php đã xuất HTML thì dùng JS chuyển hướng tránh lỗi Headers already sent
        echo "<script>window.location.href='user.php?tab=habits';</script>"; // [FIX TÍCH HỢP]: Chuyển hướng JS giữ đúng tab=habits
    }
    exit;
}

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
?>

<section class="module-card">
    <h2 class="module-title">Quản lý thói quen (Habits)</h2>

    <form action="TV3-habits/insert.php" method="POST" class="habits-add-form">
        <input type="text" name="description" class="form-control" maxlength="255" required placeholder="Nhập mô tả thói quen mới (tối đa 255 ký tự)...">
        <button type="submit" name="btnSubmit" class="btn btn-primary">Thêm</button>
    </form>

    <!-- [FIX TÍCH HỢP]: Đổi action tìm kiếm từ dashboard.php sang user.php để giữ nguyên trang khung -->
    <form action="user.php" method="GET" class="habits-search-form">
        <input type="hidden" name="tab" value="habits">
        <input type="text" id="txt1" name="q" class="form-control" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" onkeyup="showHint(this.value);" placeholder="Tìm kiếm thói quen theo mô tả...">
        <button type="submit" class="btn btn-soft">Tìm</button>
        <?php if ($q != '') { ?>
            <!-- [FIX TÍCH HỢP]: Đổi link xóa lọc sang user.php?tab=habits -->
            <a href="user.php?tab=habits" class="btn btn-outline">Xóa lọc</a>
        <?php } ?>
    </form>

    <div id="habits-list-area">
        <?php include(__DIR__ . "/search_paging.php"); // [FIX TÍCH HỢP]: Dùng __DIR__ để include ổn định khi nhúng từ user.php ?>
    </div>
</section>

<script>
let xmlhttp = getHTTPObject();

function getHTTPObject() {
    var xmlhttp;
    if (window.XMLHttpRequest) {
        xmlhttp = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    return xmlhttp;
}

function stateChanged() {
    if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
        document.getElementById("habits-list-area").innerHTML = xmlhttp.responseText;
    }
}

function showHint(str) {
    xmlhttp = getHTTPObject();
    if (xmlhttp == null) {
        alert("Trình duyệt của bạn không hỗ trợ AJAX");
        return;
    }
    let url = "TV3-habits/search_paging.php";
    url += "?q=" + encodeURIComponent(str);
    xmlhttp.onreadystatechange = stateChanged;
    xmlhttp.open("GET", url, true);
    xmlhttp.send(null);
}
</script>
