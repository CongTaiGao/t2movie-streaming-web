<?php
error_reporting(0);
ini_set('display_errors', 0);
// Xử lý cập nhật bản ghi
$alert = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $intro = $_POST['intro'];
    try{
        pdo_execute("UPDATE about SET intro=? WHERE id=1", $intro);
    // header("Location: index.php?page=introedit");
    // exit;
         $alert = '<div class="alert alert-success" role="alert">Đã xử lý thành công</div>';
    } catch (Exception $e){
        $alert = '<div class="alert alert-danger" role="alert">Không thể thực hiện thao tác</div>';
    }
    
}

// Lấy nội dung hiện tại
$about = pdo_query_one("SELECT * FROM about WHERE id=1");
?>

