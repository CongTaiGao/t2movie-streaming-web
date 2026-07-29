<?php
    // require_once('model/config.php'); 
    require_once('model/user.php');  

    $error = '';

    $user = '';
    $pass = '';


    // Kiểm tra cơ bản thông tin xác thực đăng nhập trước khi đưa đến hàm xử lý cơ sở dữ liệu
    if (isset($_POST['name']) && isset($_POST['pwd'])) {
        $error = 'Please enter your username';
        $user = $_POST['name'];
        $pass = $_POST['pwd'];

        // Không để trống tên đăng nhập
        if (empty($user)) {
            $error = 'Please enter your username';
        }

        // Không để trống mật khẩu
        else if (empty($pass)) {
            $error = 'Please enter your password';
        }

        // Mật khẩu tối thiểu 6 ký tự
        else if (strlen($pass) < 6) {
            $error = 'Password must have at least 6 characters';
        }

        else{
            $result = login($user, $pass);
            if(gettype($result) == 'boolean'){     
                
                header('Location: index.php');
                // exit();
            }
            else{
                $error = $result;
            }


        }
    }
?>


