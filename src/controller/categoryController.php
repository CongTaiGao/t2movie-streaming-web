<?php
    if(!isset($_GET['type'])){
        $iddm = 0;
    }

    else{
        $iddm = $_GET['type'];
        
    }
    if(isset($_POST['search'])){
        $key = $_POST['search']; 


    }
    else{
        $key = ''; 
    }
    // Lấy các nội dung phim theo danh mục hoặc nâng cao nếu người dùng có nhập từ khóa phim
    $danhmuc = get_video($key,0,$iddm);
    $category_list =  '';
    $cate_mobi = '';
    $cate_name = '';
    $theloai = get_category_all();


    // Hien thi cac danh muc hien co tren trang web
    foreach($theloai as $list){
        extract($list);
        if(isset($_GET['type'])&&($_GET['type'] == $id)){
            $cate_name = $name;
        }
        $category_list.= '<li class="nav-item me-4 d-none d-lg-block ">
        <a  href="'.FULL_BASE_URL."category/".$id.'" class=" nav-link text-light"  >'.$name.'</a>
        </li>';
        $cate_mobi .= '<a  href="'.FULL_BASE_URL."category/".$id.'" class="mt-4  nav-link text-light" style="text-transform: uppercase;" >'.$name.'</a>';
    }
    if(!empty($category_list)){
        $category_list =  '<ul id="menu" class="navbar-nav ms-3 mb-5" style="text-transform: uppercase;">
        '.$category_list.'
        </ul>';
    }

    // Hien thi danh sach cac noi dung phim theo danh muc
    $list_video = '';
    foreach($danhmuc as $dm){
        extract($dm);
        $name = $name;
        $list_video .='<div class=" col-thumb-mb-3 col-thumb-lg-4  col-thumb-xl-5 col-thumb-1  col-thumb-sm-2 ">
            <div class="movie-thumbnail slideup">
                <a href="'.FULL_BASE_URL."content/".$id.'">
                    <img src="'.FULL_BASE_URL.'uploads/img/thumbnail/'.$thumbnail_url.'" alt="Movie Thumbnail" class="thumbnail-img">
                    <div class="overlay">
                        <i class="bi bi-play-circle-fill play-icon"></i>
                    </div>
                </a>
                
            </div>

            <a href="#" class="fade-appear nav-link" >'.$title.'</a>

        </div>';
    } 
    if(!empty($list_video)){
        $list_video =  '<div>
        <h4 class="text-decoration-none responsive-text fade-appear mb-1  border-start border-5 border-info ps-3">'.$cate_name.'</h4>
        <div class="row-thumb mb-5 mt-1">'.$list_video.'
        </div>
    </div>';
    }
    

    // Thong bao neu khong co ket qua nao cho tu khoa phim nguoi dung tim kiem
    if(!empty($key) && empty($list_video)){

        $_GET['notfound']="No videos found with keyword: ".$key;
   }
    

    
  
?>

