<?php 
    session_start();
    
    include "model/pdo.php";


    include "view/header.php";

    
    // Nếu chưa có phiên đăng nhập thì chuyển sang trang đăng nhập
    if (!isset($_SESSION['user'])) {
        require "controller/loginController.php";
        include "view/login.php";
        exit();
    }

    include "model/config.php";


      if(isset($_GET['page'])){
        switch($_GET['page']){
            // Đến trang chủ xem phim người dùng
            case 'view':
                header ('Location: '.FULL_BASE_URL.'../');
                break;

            // Đến trang quản lý  danh mục thể loại 
            case 'genres':
                require "controller/genresController.php";
                include "view/navigation.php";
                include "view/genres.php";
                break;
            
            // Đến trang quản lý tài khoản
            case 'users':
                require "controller/usersController.php";
                include "view/navigation.php";
                include "view/users.php";
                break;


            // Đến trang quản lý thể loại - phim
            case 'movielist':
                require "controller/movielistController.php";
                include "view/navigation.php";
                include "view/movielist.php";
                break;
            
            // Đến trang quản lý đánh giá người dùng
            case 'reviews':
                require "controller/reviewsController.php";
                include "view/navigation.php";
                include "view/reviews.php";
                break;
            
            // Đến trang quản lý phim
            case 'movies':
                require "controller/moviesController.php";
                include "view/navigation.php";
                include "view/movies.php";
                
                break;
            
            // Đến trang quản lý tập phim
            case 'episodes':
                require "controller/episodesController.php";
                include "view/navigation.php";
                include "view/episodes.php";
                break;

            // Đến trang giám sát dữ liệu thống kê trang website
            case 'dashboard':
                require "controller/centerController.php";
                include "view/navigation.php";
                include "view/center.php";
                break;
                
            // Đến trang quản lý tin tức
            case 'new':
                require "controller/notifyController.php";
                include "view/navigation.php";
                include "view/notify.php";
                break;

            // Đến trang quản lý phim quảng bá
            case 'broadcast';
                require "controller/broadcastController.php";
                include "view/navigation.php";
                include "view/broadcast.php";
                break;

            // Đến trang quản lý phần giới thiệu website
            case 'introedit';
                require "controller/introeditController.php";
                include "view/navigation.php";
                include "view/introedit.php";
                break;

            // Mặc định đến trang thống kê
            default:
                require "controller/centerController.php";
                include "view/navigation.php";
                include "view/home.php";
                include "view/center.php";
                break;
        }            
    }
    else{
         // Mặc định đến trang thống kê
        require "controller/centerController.php";
        include "view/navigation.php";
        include "view/home.php";
        include "view/center.php";
    }
    
    
    include "view/footer.php";

?>