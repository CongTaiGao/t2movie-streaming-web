<?php
// require_once 'pdo.php';
// include 'header.php';
error_reporting(0);
ini_set('display_errors', 0);
// Xử lý xóa bản ghi
$alert = '';
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    pdo_execute("DELETE FROM broadcast WHERE id=?", $id);
    // header("Location: index.php?page=broadcast");
    // exit;
}

// Xử lý thêm hoặc cập nhật bản ghi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $movie_id = $_POST['movie_id'];
    try{
        if ($id) {
            // Cập nhật bản ghi
            pdo_execute("UPDATE broadcast SET movie_id=? WHERE id=?", $movie_id, $id);
        } else {
            // Thêm mới bản ghi
            pdo_execute("INSERT INTO broadcast(movie_id) VALUES(?)", $movie_id);
        }
         $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
    } catch (Exception $e){
        $alert = '<div class="alert alert-danger" role="alert">Không thể thực hiện thao tác</div>';
    }
    // header("Location: index.php?page=broadcast");
    // exit;
}

// Lấy thông tin bản ghi nếu chỉnh sửa
$broadcast = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $id = $_GET['id'];
    $broadcast = pdo_query_one("SELECT * FROM broadcast WHERE id=?", $id);
}
?>
