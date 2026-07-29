<?php 

    // Chú thích: Các controller dùng để điều hành thông tin trong trang web còn view dùng để hiển thị nó

    include "model/redirect.php";
    session_start();
    include "model/pdo.php";
    include "model/video.php";
    include "model/user.php";
    include "model/news.php";
    include "model/information.php";
    include "model/config.php";
    
    include "view/header.php";
    require "controller/navigationController.php";


    

    if(isset($_GET['page'])){
        switch($_GET['page']){
             // Yêu cầu kiểm tra xác thực đăng nhập của người dùng
            case 'checklg':
                require "controller/loginController.php";
                break;

             // Yêu cầu đến trang đăng nhập tài khoản
            case 'login':
                // echo $_SESSION['temp'];
                include "view/login.php";
                break;

            // Yêu cầu đến trang đăng ký tài khoản
            case 'register':
                include "view/register.php";
                break;

            // Yêu cầu tạo tài khoản mới
            case 'add':
                require "controller/registerController.php";

                break;
                
            // Yêu cầu đăng xuất tài khoản
            case 'logout':
                if(isset($_SESSION['show_user'])&&(count($_SESSION['show_user'])>0)){
                    unset($_SESSION['show_user']);
                    
                }
                header('location: '.FULL_BASE_URL);
                break;
            
            // Yêu cầu đến trang hồ sơ người dùng
            case 'account':
                if(isset($_SESSION['show_user'])&&(count($_SESSION['show_user'])>0)){
                    
                    include "view/navigation.php";
                    require "controller/profileController.php";
                    include "view/profile.php";
                }
                break;

             // Yêu cầu đến trang danh mục, thể loại phim
            case 'category':
               

                require "controller/categoryController.php";
                include "view/navigation.php";
                include "view/category.php";
                
                break;

            // Yêu cầu đến trang chi tiết phim
            case 'content':
                if(isset($_GET['idcontent'])){
                    $idphim = $_GET['idcontent'];
                }
                else{
                    $idphim = 0;
                }
                
                require "controller/videoinfoController.php";
                include "view/navigation.php";
                include "view/videoinfo.php";
                break;

            // Yêu cầu đến trang phát chiếu phim
            case 'watch':
                if(!$_SESSION['show_user']){
                    // $url = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                    $url = BASE_URL."$_SERVER[REQUEST_URI]";
                    $_SESSION['request'] = $url;
                    header('location: '.FULL_BASE_URL.'login');
                    die();
                    break;
                }

                require "controller/watchController.php";
                include "view/navigation.php";
                include "view/watch.php";
                break;

            // Yêu cầu đến trang tin tức
            case 'news':
                if(isset($_GET['id_new'])){
                    $idtt = $_GET['id_new'];
                }
                else{
                    $idtt = 0;
                }
                require "controller/newsController.php";
                include "view/navigation.php";
                include "view/news.php";
                break;
                
        }
    }
    else{
        // Nếu không có yêu cầu nào, mặc định đến trang chủ
        include "view/navigation.php";
        require "controller/homeController.php";
        include "view/home.php";
    }


    include "view/footer.php";


?>