<?php



    $error_info = '';
    $error_pass = '';
    $success_info = '';
    $success_pass = '';
    if(isset($_POST['confirm_pass']) && isset($_POST['new_pass'])){
        // Thông báo lỗi nếu thông tin bắt buộc bị để trống
        if(empty($_POST['confirm_pass']))
            $error_pass = 'Please type your confirm password';
        else if(empty($_POST['new_pass']))
            $error_pass = 'Please type your new password';
        
        else{
            $newpass = $_POST['new_pass'];
            $confirmpass = $_POST['confirm_pass'];
             // Thông báo lỗi nếu mật khẩu không khớp 
            if(!(strcmp($newpass, $confirmpass) == 0 )){
                $error_pass = 'New and confirm pass are not same! Please try again!';
            }
            else{
                // Cập nhật thay đổi mật khẩu của người dùng và thông báo thành công
                pass_change($newpass, $_SESSION['id_user']);
                $success_pass = 'Change password successfully';
            }
        }
    }


    if(isset($_SESSION['show_user']) && (count($_SESSION['show_user'])>0)){
        extract($_SESSION['show_user']);
        $email_pro = $email;

        
        
    }

    if(isset($_POST['change_name']) && isset($_POST['change_mail'])){
        // Thông báo lỗi nếu thông tin để trống
        if(empty($_POST['change_name']))
            $error_info = 'Profile name can\'t be blank!';
        else if(empty($_POST['change_mail']))
            $error_info = 'Email can\'t be blank!';
        // Thông báo lỗi nếu email bị trùng với email khác tồn tại
        elseif(!empty(get_user_byemail($_POST['change_mail'])) && trim($_POST['change_mail']) != trim($email_pro)){
            $error_info = 'Email is already used!';
        }
        
        else{
            $name_ch = $_POST['change_name'];
            $mail_ch = $_POST['change_mail'];
            // Cập nhật thông tin vào hồ sơ và tài khoản người dùng
            update_info_pro($name_ch, $_SESSION['id_user']);
            update_info_use($mail_ch, $_SESSION['id_user']);
            $_SESSION['show_user'] = get_session_user($_SESSION['id_user']);
                // pass_change($newpass, $_SESSION['id_user']);
            $success_info = 'Save information successfully';
            
        }
    }

    $photo_url = null;
    if (isset($_FILES['avatarinput'])) {
        $upload_dir = 'uploads/avatar/';

        // Tạo thư mục nếu chưa tồn tại
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['avatarinput']['name']);
        $target_file = $upload_dir . $file_name;
        
        // Đưa dữ liệu vào thư mục uploads avatar trang web và cập nhật địa chỉ vào cơ sở dữ liệu
        if (move_uploaded_file($_FILES['avatarinput']['tmp_name'], $target_file)) {
            $photo_url = $target_file;
            update_avt($id, $photo_url);
    
        }
    }
    

    if(isset($_SESSION['show_user']) && (count($_SESSION['show_user'])>0)){
        extract($_SESSION['show_user']);
        $_SESSION['id_user'] = $id;
        $email_pro = $email;

    }


    $pro_name = '';
    $avatar = '';
    // Lấy và hiển thị thông tin cá nhân của người dùng
    $profile = get_profile_info($id);
    foreach($profile as $pro){
        extract($pro);
        $pro_name = $profile_name;
        $avatar = $avatar_url;
    }

    // Lấy thông tin lịch sử xem phim của người dùng
    $history = get_history($id);

    




  

?>




