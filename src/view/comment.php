<?php
    include "../model/config.php";
    include "../model/video.php";
    
    $id_pro =
    $phim = $_POST['id_movie'];
    if(isset($_POST['rating']) && isset($_POST['comment'])){
        // Đăng tải bình luận cho phim
        if($_POST['comment'] == ''){

        }
        else if($_POST['rating'] == '');
        else{
            
            $profile = $_POST['id_user'];
            $rate = $_POST['rating'];
            $comment = $_POST['comment'];
            send_comment($phim, $profile, $comment, $rate);
        }

        
 
   
    }

    // Xóa bình luận theo yêu cầu người dùng
    if(isset($_POST['comment_del'])){
        del_comment($_POST['comment_del']);
        $profile = $_POST['proid'];

    }
    // Cập nhật lại bảng danh sách bình luận sau khi nhấn đăng tải bình luận
    
    $comment_phim = get_comment($phim);
    if (!empty($comment_phim)) {
        foreach($comment_phim as $c) {
            extract($c);
        
            if($profile != ''){

                if ($profile == $profile_id){
                    $deletebtn = '<i class = "btn btn-outline-danger ms-2" onclick="deletecomment('.$id.','. $movie_id.','.$profile_id.')">-</i>';
                    
                }
                else{
                    $deletebtn = '';
                }
            }
            else{
                $deletebtn = '';
            }
            if($avatar_url != ''){
            echo '<div class="col-lg-1  col-md-2 col-sm-2 col-2 pt-3 pb-3">
                <div class="avatar-rate-container " >
                    <img src="'.FULL_BASE_URL.'../'.$avatar_url.'" alt="" id="pre_avt">
                    

                    </div>
            </div>

            <div class="col-lg-11  col-md-10 col-sm-10 col-10">
            <i class="text-secondary">'.$created_at.$deletebtn.'</i>
            <div class="fw-bold">'.$profile_name.' <span style="color:gold;" >&#9733;</span>'.$rating.'</div>
            <div class="" style="word-wrap: break-word;">'.$content.' </div>
            </div>';
            }
            else{
                echo '<div class="col-lg-1  col-md-2 col-sm-2 col-2 pt-3 pb-3">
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
        
    
    exit();

?>