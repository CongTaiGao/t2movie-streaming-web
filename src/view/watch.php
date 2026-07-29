<?php


?>
 

 <body class = "fade-appear bg-gradient-m " >
    <!-- Phần trình chiếu xem phim -->
    <div class="night-stream">

        <div id="video-play">
            <div class="container mt-4 ps-5 pe-5">
                
                <a class="card bg-dark " onclick="play()">
                
                <video id="streaming"  controls>
                    <source src="<?= FULL_BASE_URL ?>uploads/video/movies/<?=$video?>" type="video/mp4 ">

                </video>
                <button class="play-btn-stream" id="playStream" >
                    <i class="bi bi-play-fill"></i> 
                </button>

                </a>

            </div>
        </div>
        

    </div>


<!-- Hiển thị các phần, mùa phim và các tập phim nếu là series -->
<div class="text-light bg-black">
        

        <?= $season_display ?>

</div>
<div class="display-wrapper">
<div class=" info-background" style="background-image: linear-gradient(to top, rgb(0, 0, 0,0)  , rgba(0, 0, 0, 0)) ,url(<?=FULL_BASE_URL?>uploads/img/thumbnail/<?= $background?>); background-position: center; background-size:cover;">
<div class="night-bot-shadow text-light " >
    <div class=" text-light bg-content-lineshadow-top-m" >
 

    <div class="container   short-info ps-5 pe-5">
                <!-- Các thông tin chi tiết về phim -->
                <div class="row ">
                    
                    <?= $info1 ?>

         
                </div>

    </div>
    </div>

</div>




</div>

<div class="bg-content-lineshadow-bot-m text-light " >
    <div class=" container-md ">
    <h4 class="text-decoration-none responsive-text fade-appear  fw-bold   ">@COMMENT <span style="color:gold;" >&#9733;</span><?php extract($avg_rate[0]); echo $avgrate?></h4>
        <div class="row pt-3 pb-3 ms-3 me-3">
          
            <div class="col-lg-1  col-md-2 col-sm-2 col-2">
                    <div class="avatar-rate-container " >
                        <?php
                            if($avatar != ''){
                                echo '<img src="'.FULL_BASE_URL.$avatar.'" alt="avt" id="pre_avt">';
                            }
                        ?>
                    </div>
            </div>
           <!-- Thanh input bình luận người dùng -->
            <div class="col-lg-11  col-md-10 col-sm-10 col-10">
            <form  method="post" id="upcomment">
                <div class="star-rating">
                    <input  name="id_user" value="<?= $id_pro?>" type="text" style="display: none; " >
                    <input  name="id_movie" value="<?= $idphim?>" type="text" style="display: none; " >
                    <input type="radio" name="rating" id="star5" value="5"><label for="star5">&#9733;</label>
                    <input type="radio" name="rating" id="star4" value="4"><label for="star4">&#9733;</label>
                    <input type="radio" name="rating" id="star3" value="3"><label for="star3">&#9733;</label>
                    <input type="radio" name="rating" id="star2" value="2"><label for="star2">&#9733;</label>
                    <input type="radio" name="rating" id="star1" value="1"><label for="star1">&#9733;</label>
                </div>
                <div> <input id="com_place" name="comment" type="text" value="" class="fade-appear  underline-comment  fw-bold" placeholder="Enter your comment">
                <span class="underline-com"></span>

                </div>
                
                
                <button class="btn btn-success me-2" type="button" style="display:none"></button>
            </form>
            
            <!-- <button type="submit" name="submit">Gửi đánh giá</button> -->
            </div>
    


        </div>

        <!-- Hiển thị các bình luận của  phim -->
        <div class="row pt-3 pb-3 ms-3 me-3 scroll-his" id="com_show" style="height: 50vh; overflow-y: auto">
            <?= $html_comment ?> 
     

      </div>
    </div>
    <div class=" section-container-sm ">
        <div class="row ">
  
       
        <!-- Nội dung phim khác tương đồng -->
        <h4 class="text-decoration-none responsive-text fade-appear  fw-bold  ">RELATED CONTENTS</h4>

            <?= $relate_display ?>

        </div>



    
    </div>
</div>
</div>

<script> 
    const base_url = "<?= FULL_BASE_URL ?>";
</script>
<script src="<?= FULL_BASE_URL?>view/js/comment.js" ></script>
<script src="<?= FULL_BASE_URL ?>view/js/myjs2.js" ></script>
</body>

        