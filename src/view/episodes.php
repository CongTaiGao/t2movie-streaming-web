<?php
    include "../model/config.php";
    include "../model/video.php";
    $ep_display = '';


    if (isset($_POST['season']) && isset($_POST['movieId'])) {
        $season = intval($_POST['season']);  // Chuyển thành số nguyên
        $movieId = intval($_POST['movieId']);

        // echo $SESSION['id'];
        $episodes = get_ep_ctg_byid($movieId, $season);

        // Kiểm tra nếu có dữ liệu
        if (!empty($episodes)) {
            $ep_display = '';
            foreach($episodes as $ep) {
                extract($ep);
                // Hiển thị các nội dung tập phim khi xem phim
                echo '<div class=" col-thumb-mb-3 col-thumb-lg-4  col-thumb-xl-5 col-thumb-1  col-thumb-sm-2 ">
                    <div class="movie-thumbnail slideup">
                        <a href="#" onclick="playEpisode('.$movieId.','.$season_number.','.$episode_number.')">
                            <img src="'.FULL_BASE_URL.'../uploads/img/thumbnail/'.$thumbnail_url.'" alt="Movie Thumbnail" class="thumbnail-img">
                            <div class="overlay">
                                <i class="bi bi-play-circle-fill play-icon"></i>
                            </div>
                        </a>
                        
                    </div>
        
                    <a href="#" class="fade-appear nav-link" >'.$title.'</a>
        
                </div>';
            }
        } else {

        }
        exit();
    }


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $idmovie = $_POST["idmovie"] ?? null;
        $season = $_POST["season"] ?? null;
        $episode = $_POST["episode"] ?? null;
    
        if ($idmovie && $season && $episode) {
            // Giả sử đây là hàm lấy URL video từ database
            $video_parameter = get_video_byep($idmovie, $season, $episode);
    
            // Phóng tập khác của phim lên sau khi người dùng bấm chuyển tập series 
            if(!empty($video_parameter)){
                foreach($video_parameter as $vd){
                    extract($vd);
                    echo  '<div class="container mt-4">
                    
                    <a class="card bg-dark " onclick="play()">
                    
                      <video id="streaming"  controls>
                          <source src="'.FULL_BASE_URL.'../uploads/video/movies/'.htmlspecialchars($video_url).'" type="video/mp4 ">
      
                      </video>
                      <button class="play-btn-stream" id="playStream" >
                          <i class="bi bi-play-fill"></i> 
                      </button>
      
                    </a>
      
                    </div>';
                }
            }
    
                  

        }
    }
?>



<?php


?>
