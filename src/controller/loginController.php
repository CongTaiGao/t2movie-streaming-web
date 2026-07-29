<?php 
    if(isset($_POST['name'])&& isset($_POST['pwd'] )){
        $user = $_POST["name"];
        $pass = $_POST["pwd"];
        $check = checkuser($user, $pass);
     
        // Kiểm tra xem dữ liệu đăng nhập có tồn tại/ khớp trên cơ sở dữ liệu không
        if(is_array($check) &&(count($check))){
            $_SESSION['show_user']=$check;
            // Trả về trang phim trước người dùng truy cập nhưng chưa đăng nhập tài khoản
            if(isset($_SESSION['request'])){
                $url = $_SESSION['request'];
                unset($_SESSION['request']);
                header('location: '.$url.'');
                // break;
            }
            header('location: '.FULL_BASE_URL);
        }
        else{
            // Nếu không có một bản ghi nào trùng khớp với thông tin mà người dùng đăng nhập
            // thì thông báo lỗi
            $error = "Incorrect username or password";
            $_SESSION['alert']=$error;
            

            header('location: '.FULL_BASE_URL.'login');

        }
    }

?>