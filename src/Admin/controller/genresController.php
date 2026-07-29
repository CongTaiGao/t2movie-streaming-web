<?php
error_reporting(0);
ini_set('display_errors', 0);
$alert = '';
// Xử lý xóa bản ghi
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    pdo_execute("DELETE FROM genres WHERE id=?", $id);
    $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
}

// Xử lý thêm hoặc cập nhật bản ghi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];

    try{
    if ($id) {
        // Cập nhật bản ghi
        pdo_execute("UPDATE genres SET name=? WHERE id=?", $name, $id);
    } else {
        // Thêm mới bản ghi
        pdo_execute("INSERT INTO genres(name) VALUES(?)", $name);
    }

    $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
    } catch (Exception $e){
        $alert = '<div class="alert alert-danger" role="alert">Không thể thực hiện thao tác</div>';
    }

}

// Lấy thông tin bản ghi nếu chỉnh sửa
$genre = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $id = $_GET['id'];
    $genre = pdo_query_one("SELECT * FROM genres WHERE id=?", $id);
}
?>
