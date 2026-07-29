<?php
// require_once 'pdo.php';
// include 'header.php';
error_reporting(0);
ini_set('display_errors', 0);
$alert = '';
// Xử lý xóa bản ghi
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    pdo_execute("DELETE FROM episodes WHERE id=?", $id);
    $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
}

// Xử lý thêm hoặc cập nhật bản ghi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $movie_id = $_POST['movie_id'];
    $season_number = $_POST['season_number'];
    $episode_number = $_POST['episode_number'];
    $title = $_POST['title'];
    $duration = $_POST['duration'];
    $release_date = $_POST['release_date'];

    // Xử lý upload video
    $video_path = $_POST['old_video_url'] ?? '';
    try{
    if (isset($_FILES['video_url']) && $_FILES['video_url']['error'] == 0) {
        $videoName = uniqid() . '_' . basename($_FILES['video_url']['name']);
        $videoExt = strtolower(pathinfo($videoName, PATHINFO_EXTENSION));
        if (in_array($videoExt, ['mp4'])) {
            $targetDir = "../uploads/video/movies/";
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $videoPathTemp = $targetDir . $videoName;
            move_uploaded_file($_FILES['video_url']['tmp_name'], $videoPathTemp);
            $video_path = $videoName;
        }
    }

    // Xử lý upload hình ảnh thumbnail
    $thumb_path = $_POST['old_thumbnail_url'] ?? '';
    if (isset($_FILES['thumbnail_url']) && $_FILES['thumbnail_url']['error'] == 0) {
        $thumbName = uniqid() . '_' . basename($_FILES['thumbnail_url']['name']);
        $thumbExt = strtolower(pathinfo($thumbName, PATHINFO_EXTENSION));
        if (in_array($thumbExt, ['jpg', 'jpeg', 'png', 'webp'])) {
            $targetDirImg = "../uploads/img/thumbnail/";
            if (!file_exists($targetDirImg)) {
                mkdir($targetDirImg, 0777, true);
            }
            $thumbPathTemp = $targetDirImg . $thumbName;
            move_uploaded_file($_FILES['thumbnail_url']['tmp_name'], $thumbPathTemp);
            $thumb_path = $thumbName;
        }
    }

    if ($id) {
        // Cập nhật bản ghi
        pdo_execute("UPDATE episodes SET movie_id=?, season_number=?, episode_number=?, title=?, duration=?, release_date=?, video_url=?, thumbnail_url=? WHERE id=?", 
            $movie_id, $season_number, $episode_number, $title, $duration, $release_date, $video_path, $thumb_path, $id);
    } else {
        // Thêm mới bản ghi
        pdo_execute("INSERT INTO episodes(movie_id, season_number, episode_number, title, duration, video_url, thumbnail_url, release_date) VALUES(?,?,?,?,?,?,?,?)",
            $movie_id, $season_number, $episode_number, $title, $duration, $video_path, $thumb_path, $release_date);
    }

        $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
    } catch (Exception $e){
        $alert = '<div class="alert alert-danger" role="alert">Không thể thực hiện thao tác</div>';
    }

}

// Lấy thông tin bản ghi nếu chỉnh sửa
$episode = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $id = $_GET['id'];
    $episode = pdo_query_one("SELECT * FROM episodes WHERE id=?", $id);
}
?>
