<?php
error_reporting(0);
ini_set('display_errors', 0);
// Xử lý xóa bản ghi
$alert = '';
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    pdo_execute("DELETE FROM reviews WHERE id=?", $id);
    $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
}

// Xử lý thêm hoặc cập nhật bản ghi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $movie_id = $_POST['movie_id'];
    $profile_id = $_POST['profile_id'];
    $content = $_POST['content'];
    $rating = $_POST['rating'];
    try{
        if ($id) {
            // Cập nhật bản ghi
            pdo_execute("UPDATE reviews SET movie_id=?, profile_id=?, content=?, rating=? WHERE id=?", 
                $movie_id, $profile_id, $content, $rating, $id);
        } else {
            // Thêm mới bản ghi
            pdo_execute("INSERT INTO reviews(movie_id, profile_id, content, rating) VALUES(?,?,?,?)",
                $movie_id, $profile_id, $content, $rating);
        }
        $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
    } catch (Exception $e){
        $alert = '<div class="alert alert-danger" role="alert">Không thể thực hiện thao tác</div>';
    }

}

// Lấy thông tin bản ghi nếu chỉnh sửa
$review = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $id = $_GET['id'];
    $review = pdo_query_one("SELECT * FROM reviews WHERE id=?", $id);
}
?>
