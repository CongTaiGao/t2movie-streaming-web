<?php

error_reporting(0);
ini_set('display_errors', 0);


// Xử lý xóa bản ghi
$alert = '';
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    pdo_execute("DELETE FROM users WHERE id=?", $id);
    $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
}

// Xử lý thêm hoặc cập nhật bản ghi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    try{
        if ($id) {
            // Cập nhật bản ghi
            pdo_execute("UPDATE users SET username=?, email=?, password=? WHERE id=?", 
                $username, $email, $password, $id);
        } else {
            // Thêm mới bản ghi
            pdo_execute("INSERT INTO users(username, email, password) VALUES(?,?,?)",
                $username, $email, $password);
        }
                
        $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
    } catch (Exception $e){
        $alert = '<div class="alert alert-danger" role="alert">Không thể thực hiện thao tác</div>';
    }

}

// Lấy thông tin bản ghi nếu chỉnh sửa
$user = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $id = $_GET['id'];
    $user = pdo_query_one("SELECT * FROM users WHERE id=?", $id);
}
?>
