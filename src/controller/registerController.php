<?php 
    if(isset($_POST['name'])&& isset($_POST['pwd'] ) && isset($_POST['email'])){
        // Tao tai khoan nguoi dung
        if(empty(get_user($_POST['name']))){
            $username = $_POST['name'];
            $pwd = $_POST['pwd'];
            $mail = $_POST['email'];
            user_add($username, $pwd, $mail);
            profile_add($username);
        }
        elseif(!empty(get_user_byemail($_POST['email']))){
            // Thong bao loi neu email da ton tai
            $error = "Email already exists! try another!";
            $_SESSION['alert']=$error;
            

            header('location: '.FULL_BASE_URL.'register');
            // break;
        }
        else{
            // Thong bao loi neu username da ton tai
            $error = "Username already exists! try another!";
            $_SESSION['alert']=$error;
            

            header('location: '.FULL_BASE_URL.'register');
            // break;
        }
    }
    // Neu dang ky thanh cong, chuyen nguoi dung den trang dang nhap
    header('location: '.FULL_BASE_URL.'login');

?> 