<?php
error_reporting(0);
ini_set('display_errors', 0);
$alert = '';
// Xử lý xóa bản ghi
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $movie_id = $_GET['movie_id'];
    $genre_id = $_GET['genre_id'];
    pdo_execute("DELETE FROM movie_genres WHERE movie_id=? AND genre_id=?", $movie_id, $genre_id);
    $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
}

// Xử lý thêm hoặc cập nhật bản ghi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_movie = $_POST['old_movie_id'];
    $old_genre = $_POST['old_genre_id'];
    $movie_id = $_POST['movie_id'];
    $genre_id = $_POST['genre_id'];

    try{
        if ($old_movie) {
            // Cập nhật bản ghi
            pdo_execute("UPDATE movie_genres SET movie_id=?, genre_id=? WHERE movie_id=? AND genre_id=?", 
                $movie_id, $genre_id, $old_movie, $old_genre);
        } else {
            // Thêm mới bản ghi
            pdo_execute("INSERT INTO movie_genres(movie_id, genre_id) VALUES(?,?)", $movie_id, $genre_id);
        }
        $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
    } catch (Exception $e){
        $alert = '<div class="alert alert-danger" role="alert">Không thể thực hiện thao tác</div>';
    }

}

// Lấy thông tin bản ghi nếu chỉnh sửa
$movie_id = $genre_id = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $movie_id = $_GET['movie_id'];
    $genre_id = $_GET['genre_id'];
}
?>



