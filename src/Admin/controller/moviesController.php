<?php
error_reporting(0);
ini_set('display_errors', 0);

// Xử lý xóa bản ghi
$alert = '';
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    pdo_execute("DELETE FROM movies WHERE id=?", $id);
    $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
}

// Xử lý thêm hoặc cập nhật bản ghi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try{
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $release_year = $_POST['release_year'];
        $duration = $_POST['duration'];
        $language = $_POST['language'];
        $country = $_POST['country'];
        $age_rating = $_POST['age_rating'];
        $trailer_url_yt = $_POST['trailer_url_yt'];
        $type = $_POST['type'];

        // Xử lý upload poster
        $poster_path = $_POST['old_poster_url'] ?? '';

        if (isset($_FILES['poster_url']) && $_FILES['poster_url']['error'] == 0) {
            $posterName = uniqid() . '_' . basename($_FILES['poster_url']['name']);
            $posterExt = strtolower(pathinfo($posterName, PATHINFO_EXTENSION));
            if (in_array($posterExt, ['jpg', 'jpeg', 'png', 'webp'])) {
                $targetDirImg = "../uploads/img/poster/";
                if (!file_exists($targetDirImg)) {
                    mkdir($targetDirImg, 0777, true);
                }
                $posterPathTemp = $targetDirImg . $posterName;
                move_uploaded_file($_FILES['poster_url']['tmp_name'], $posterPathTemp);
                $poster_path = $posterName;
            }
        }

        // Xử lý upload thumbnail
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

        // Xử lý upload trailer video
        $trailer_path = $_POST['old_trailer_url'] ?? '';
        if (isset($_FILES['trailer_url']) && $_FILES['trailer_url']['error'] == 0) {
            $trailerName = uniqid() . '_' . basename($_FILES['trailer_url']['name']);
            $trailerExt = strtolower(pathinfo($trailerName, PATHINFO_EXTENSION));
            if (in_array($trailerExt, ['mp4'])) {
                $targetDirVid = "../uploads/video/trailer/";
                if (!file_exists($targetDirVid)) {
                    mkdir($targetDirVid, 0777, true);
                }
                $trailerPathTemp = $targetDirVid . $trailerName;
                move_uploaded_file($_FILES['trailer_url']['tmp_name'], $trailerPathTemp);
                $trailer_path = $trailerName;
            }
        }

        // Xử lý upload video chính
        $video_path = $_POST['old_video_url'] ?? '';
        if (isset($_FILES['video_url']) && $_FILES['video_url']['error'] == 0) {
            $videoName = uniqid() . '_' . basename($_FILES['video_url']['name']);
            $videoExt = strtolower(pathinfo($videoName, PATHINFO_EXTENSION));
            if (in_array($videoExt, ['mp4'])) {
                $targetDirVid = "../uploads/video/movies/";
                if (!file_exists($targetDirVid)) {
                    mkdir($targetDirVid, 0777, true);
                }
                $videoPathTemp = $targetDirVid . $videoName;
                move_uploaded_file($_FILES['video_url']['tmp_name'], $videoPathTemp);
                $video_path = $videoName;
            }
        }

        if ($id) {
            // Cập nhật bản ghi
            pdo_execute("UPDATE movies SET title=?, description=?, release_year=?, duration=?, language=?, country=?, age_rating=?, poster_url=?, thumbnail_url=?, trailer_url=?, video_url=?, trailer_url_yt=?, type=? WHERE id=?", 
                $title, $description, $release_year, $duration, $language, $country, $age_rating, $poster_path, $thumb_path, $trailer_path, $video_path, $trailer_url_yt, $type, $id);
        } else {
            // Thêm mới bản ghi
            pdo_execute("INSERT INTO movies(title, description, release_year, duration, language, country, age_rating, poster_url, thumbnail_url, trailer_url, video_url, trailer_url_yt, type) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)",
                $title, $description, $release_year, $duration, $language, $country, $age_rating, $poster_path, $thumb_path, $trailer_path, $video_path, $trailer_url_yt, $type);
        }
        $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
    } catch (Exception $e){
        $alert = '<div class="alert alert-danger" role="alert">Không thể thực hiện thao tác</div>';
    }

}

// Lấy thông tin bản ghi nếu chỉnh sửa
$movie = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $id = $_GET['id'];
    $movie = pdo_query_one("SELECT * FROM movies WHERE id=?", $id);
}
?>
