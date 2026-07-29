<?php

    if(isset($_GET['id_watch'])){
    $idphim = $_GET['id_watch'];
    }
    else{
        $idphim = 0;
    }
        
    // $SESSION['id'] = $idphim;
    $index_content = get_video_byid($idphim);
    $iduser = $_SESSION['show_user']['id'];
    $idpro = get_profile_info($iduser);
    // Cập nhật lượt xem của người dùng khi truy cập xem phim
    update_history($idpro[0][0], $idphim);

    
    $info1 = '';
    $type_video = '';
    $video = '';
    // Lấy và hiển thị thông tin chi tiết cơ bản cho phim
    foreach($index_content as $cont){
        extract($cont);
        $idphim = $id;
        $background = $thumbnail_url;
        $type_video = $type;
        $video = $video_url;
        $info1 = '         
            <div class="row ">
            <div class="col-md-12 col-lg-2 ">
            <img src="'.FULL_BASE_URL.'uploads/img/poster/'.$poster_url.'" alt="Movie Poster" class="poster-m" id="poster">
            </div>
            <div class=" col-md-12 col-lg-10">
            <h2 id="title" class="fw-bold ">'.$title.'</h2>
            <p><div class="fw-bold ">Duration:</div> <span class="content-nd" id="duration">'.$duration.'</span></p>
            <p><div class="fw-bold ">Country:</div> <span class="content-nd" id="country">'.$country.'</span></p>
            <p><div class="fw-bold ">Language:</div> <span class="content-nd" id="language">'.$language.'</span></p>
            <p><div class="fw-bold ">Released:</div> <span class="content-nd"id="release_year">'.$release_year.'</span></p>
            <p><div class="fw-bold ">Description:</div> <span class="content-nd"id="description">'.$description.'</span></p>

         

            </div>         
            </div>'
        ;

    } 

    $id_pro = '';
    $avatar = '';
     // Lấy thông tin hồ sơ người dùng để cho phép bình luận
    $profile = get_profile_info($_SESSION['show_user']['id']);
    foreach($profile as $pro){
        extract($pro);
        $id_pro = $id;
        $pro_name = $profile_name;
        $avatar = $avatar_url;
    }

    $comment_phim = get_comment($idphim);
    $html_comment = '';
    $avg_rate = get_AVGrating($idphim);
    // Lấy và hiển thị tổng điểm trung bình đánh giá, danh sách các bình luận cho phim
    if (!empty($comment_phim)) {
        foreach($comment_phim as $c) {
            extract($c);
            if ($id_pro == $profile_id)
                $deletebtn = '<i class = "btn btn-outline-danger ms-2" onclick="deletecomment('.$id.','. $movie_id.','.$id_pro.')">-</i>';
            else{
                $deletebtn = '';
            }
            if($avatar_url != ''){
                $html_comment .= '<div class="col-lg-1  col-md-2 col-sm-2 col-2 pt-3 pb-3">
                        <div class="avatar-rate-container " >
                        <img src="'.FULL_BASE_URL.'/'.$avatar_url.'" alt="avt" id="pre_avt">
                        

                        </div>
                </div>

                <div class="col-lg-11  col-md-10 col-sm-10 col-10">
                <i class="text-secondary">'.$created_at.$deletebtn.'</i>
                <div class="fw-bold">'.$profile_name.' <span style="color:gold;" >&#9733;</span>'.$rating.'</div>
                <div class="" style="word-wrap: break-word;">'.$content.' </div>
                </div>';
            }
            else{

                 $html_comment .= '<div class="col-lg-1  col-md-2 col-sm-2 col-2 pt-3 pb-3">
                <div class="avatar-rate-container " >
                
                        </div>
                </div>

                <div class="col-lg-11  col-md-10 col-sm-10 col-10">
                <i class="text-secondary">'.$created_at.$deletebtn.'</i>
                <div class="fw-bold">'.$profile_name.' <span style="color:gold;" >&#9733;</span>'.$rating.'</div>
                <div class="" style="word-wrap: break-word;">'.$content.' </div>
                </div>';
            }
        }
    }

    // Lấy và hiển thị các tập phim theo mùa phim nếu phim là phim dài tập
    $season_display = '';
    if($type_video == 'series'){
        $flag = false;
        $season_option = get_season_byid($idphim);
        if(!empty($season_option)){
            $season_display = '<div class=" section-container-sm ">
                <select id="seasonSelect" class="btn-season form-select">';
            foreach($season_option as $option){
                extract($option);
                if($flag){
                    $season_display .= '<option class="bg-dark op-season" value="'.$season_number.'|'.$idphim.'" ><i class="bi bi-menu-button"></i> Season '.$season_number.'</option>';
                }

                else{
                    $season_display .= '<option class="bg-dark op-season" value="'.$season_number.'|'.$idphim.'" selected><i class="bi bi-menu-button"></i> Season '.$season_number.'</option>';
                    $flag = true;
                }

            }

            $season_display .= '</select>
                <div id="episodeList" class="row mt-4">
                </div>
                </div>';
        }
        
    }


    // Lay va hien thi danh sach cac noi dung lien quan den phim
    $relate_display = '';
    $danhmuc = get_ctg_relate($idphim);
    foreach($danhmuc as $dm){
        extract($dm);
        $relate_display .='<div class=" col-thumb-mb-3 col-thumb-lg-4  col-thumb-xl-5 col-thumb-1  col-thumb-sm-2 ">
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
    if(!empty($relate_display)){
        $relate_display =  '<div>
        
        <div class="row-thumb mb-5 mt-1">'.$relate_display.'
        </div>
    </div>';
    }

    


?>
 
