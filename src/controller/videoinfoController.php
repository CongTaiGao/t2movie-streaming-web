<?php

    $index_content = get_video_byid($idphim);
    $info1 = '';
    // Lay va hien thi cac thong tin chi tiet co ban cho phim duoc chon
    foreach($index_content as $cont){

        extract($cont);
        $background = $thumbnail_url;
        $title_name = $title;
        // Thong tin poster, tieu de, thoi luong, quoc gia, ngon ngu, nam phat hanh, trailer phim
        $info1 = '         
            <div class="row ms-3">
            <div class="col-md-12 col-lg-2 ">
            <img src="'.FULL_BASE_URL.'uploads/img/poster/'.$poster_url.'" alt="Movie Poster" class="poster-m" id="poster">
            </div>
            <div class=" col-md-12 col-lg-4">
            <h2 id="title" class="fw-bold ">'.$title.'</h2>
            <p><div class="fw-bold ">Duration:</div> <span class="content-nd" id="duration">'.$duration.'</span></p>
            <p><div class="fw-bold ">Country:</div> <span class="content-nd" id="country">'.$country.'</span></p>
            <p><div class="fw-bold ">Language:</div> <span class="content-nd" id="language">'.$language.'</span></p>
            <p><div class="fw-bold ">Released:</div> <span class="content-nd"id="release_year">'.$release_year.'</span></p>

            <a href="'.FULL_BASE_URL.'watch/'.$id.'"class="btn btn-success play-area " ><i class= "bi bi-play-circle-fill play-icon play-button" ></i></a>
            
            </div>
                       <div class="col-md-12 col-sm-12 col-lg-6 pt-5 pt-lg-0"><h2 id="title" class="fw-bold">TRAILER</h2>
                        <div class="trailer_yt">
                            <iframe  width="100%" height="100%" src="'.$trailer_url_yt.'" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    </div>         
            </div>
            
            '
        ;
        // Mo ta cua phim
        $info2 =    ' 
                    <div class="col-md-12 col-lg-12">
                        <h2 id="title" class="fw-bold">DESCRIPTION</h2>
                        <div id="description" class="content-nd font-nd">'.$description.'</div>
                    </div>';
        
    } 
     // Lay va hien thi danh sach cac noi dung phim lien quan khac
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
