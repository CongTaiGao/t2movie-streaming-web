<?php
    $log_out_hide = '';
    $sign_hide = '';
    // Thay đổi giữa nút bấm đăng nhập nếu người dùng chưa đăng nhập tài khoản
    // hoặc nút truy cập vào trang hồ sơ người dùng và nút đăng xuất khỏi tài khoản
    if(isset($_SESSION['show_user']) && (count($_SESSION['show_user'])>0)){
        extract($_SESSION['show_user']);
        $acc_show = '<a href="'.FULL_BASE_URL.'account" class="btn btn-outline-danger text-light fw-bold" name="loginform">'.$username.'</a>';
        $acc_show .= '<a href="'.FULL_BASE_URL.'logout" class="fw-bold mx-2 text-light d-none d-lg-block" name="loginform">Log out</a>';
        $log_out_hide = '<a href="'.FULL_BASE_URL.'logout" class="fw-bold mx-2 text-light " name="loginform">Log out</a>';
        
    }
    else{
        $acc_show = '<a href="'.FULL_BASE_URL.'login" class="btn btn-info text-light d-none d-lg-block" name="loginform">Sign in</a>';
        $sign_hide = '<a href="'.FULL_BASE_URL.'login" class="fw-bold mx-3 text-light" name="loginform">Sign in</a>';
    }

    
    // Lấy và hiển thị nội dung giới thiệu về trang web trong hộp thoại 'about'
    $gt_display = '';

    $gioithieu = get_about();
    if(!empty($gioithieu)){
        extract($gioithieu[0]);

        $gt_display .= $intro;
    }
    else{
        $gt_display = "Hien tai khong co thong tin hien thi!";
    }

?>


