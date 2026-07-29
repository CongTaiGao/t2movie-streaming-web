<?php
error_reporting(0);
ini_set('display_errors', 0);
// Tạo thư mục upload nếu chưa có
$upload_dir = '../uploads/new/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}
$alert = '';
// Xử lý xóa bản ghi
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    $event = pdo_query_one("SELECT thumbnail_url FROM news WHERE id=?", $id);
    if ($event && $event['thumbnail_url']) {
        $file_path = $upload_dir . $event['thumbnail_url'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    pdo_execute("DELETE FROM news WHERE id=?", $id);

}

// Xử lý thêm hoặc cập nhật bản ghi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $source = $_POST['source'];
    $link = $_POST['link'];
    // $type = $_POST['type'];
    $thumbnail = null;


    try{
        if (!empty($_FILES['thumbnail_url']['name'])) {
            $ext = pathinfo($_FILES['thumbnail_url']['name'], PATHINFO_EXTENSION);
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array(strtolower($ext), $allowed_exts)) {
                $thumbnail = uniqid() . "." . $ext;
                move_uploaded_file($_FILES['thumbnail_url']['tmp_name'], $upload_dir . $thumbnail);
            }
        }

        if ($id) {
            if ($thumbnail) {
                pdo_execute("UPDATE news SET title=?, description=?, thumbnail_url=?, source=?, link=?  WHERE id=?", 
                    $title, $description, $thumbnail, $source, $link,  $id);
            } else {
                pdo_execute("UPDATE news SET title=?, description=?, source=?, link=? WHERE id=?", 
                    $title, $description, $source, $link,  $id);
            }
        } else {
            pdo_execute("INSERT INTO news(title, description, thumbnail_url, dateupload, source, link) VALUES(?, ?, ?, NOW(), ?, ?)",
                $title, $description, $thumbnail, $source, $link, );
        }
         $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
    } catch (Exception $e){
        $alert = '<div class="alert alert-danger" role="alert">Không thể thực hiện thao tác</div>';
    }

}

// Lấy bản ghi nếu chỉnh sửa
$event = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $id = $_GET['id'];
    $event = pdo_query_one("SELECT * FROM news WHERE id=?", $id);
}
?>
