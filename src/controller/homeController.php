<?php

    $content_display = '';
    
    $counter = 0;
    $theloai = get_category_all();
    $coming = get_broadcast();
    // Lay va hien thi cac noi dung phim theo tung danh muc co trong co so du lieu
    foreach($theloai as $tl){
        if($counter == 5){
            break;
        }
        extract($tl);
        $name_type = $name;
        $iddm = $id;
        $content = get_video_ctg(10,$iddm);
        if(!empty($content)){
                $content_display .= '<div class=""><a href="'.FULL_BASE_URL."category/".$id.'" class="h4 text-decoration-none responsive-text fade-appear mb-1  border-start border-5 border-info ps-3" >'.$name.'</a>
                <div class="row-thumb mb-5 mt-1 scroll-movie scroll-his " data-aos="fade-right" data-aos-easing="ease-in-out"  data-aos-duration="1200">';

                
                foreach($content as $cont){
                    extract($cont);
                    $content_display .= '
                        <div class=" col-thumb-mb-3 col-thumb-lg-4  col-thumb-xl-5 col-thumb-1  col-thumb-sm-2 " >
                        <div class="movie-thumbnail slideup" >
                        <a href="'.FULL_BASE_URL."content/".$id.'">
                            <img src="uploads/img/thumbnail/'.$thumbnail_url.'" alt="Movie Thumbnail" class="thumbnail-img">
                            <div class="overlay">
                            <i class="bi bi-play-circle-fill play-icon"></i>
                            </div>
                            </a>
                        </div>
                        <a href="#" class="fade-appear nav-link" >'.$title.'</a>
                        </div> 
                        ';


                
            }
            $counter += 1;
            $content_display .= '</div> </div>';
        }
        
     }

     $trailer_display = '';
     $trailer_count = 0;
     // Lay va hien thi cac noi dung phim duoc quang ba
     if($coming != null){

        foreach ($coming as $cm){
            extract($cm);
            if($trailer_count == 0){
                $trailer_display .=      "<div class='carousel-item active'>
                <div class='video-overlay'></div>
                    <video class='d-block w-100' autoplay loop muted>
                        <source src='uploads/video/trailer/".$trailer_url."' type='video/mp4'> lay video upload
                    </video> 
                <div class='banner-container'>
                    <div class='banner-content'>
                        <img src='uploads/img/poster/".$poster_url."' class='poster' alt='poster 2'>
                        <h3 class='title fw-bold'>".$title."</h3>
                        <div class='description'>".$description."</div>
                        <a href='".FULL_BASE_URL."content/".$id."' class= 'btn btn-secondary mt-3'> Let's explore</a>
                    </div>
                </div>
            </div>";
            }
            else{
                
                    $trailer_display .=  "<div class='carousel-item '>
                        <div class='video-overlay'></div>
                            <video class='d-block w-100' autoplay loop muted>
                                <source src='uploads/video/trailer/".$trailer_url."' type='video/mp4'> lay video upload
                            </video> 
                        <div class='banner-container'>
                            <div class='banner-content'>
                                <img src='uploads/img/poster/".$poster_url."' class='poster' alt='poster 2'>
                                <h3 class='title fw-bold'  >".$title."</h3>
                                <div class='description'>".$description."</div>
                                <a href='".FULL_BASE_URL."content/".$id."'class= 'btn btn-secondary mt-3'> Let's explore</a>
                            </div>
                        </div>
                    </div>";
            }
            $trailer_count +=1;
        }
    }


    // Lay va hien thi muc tin tuc
    $new_display = '';
    $tintuc = get_new(0);
    foreach($tintuc as $tt){
        extract($tt);
        $new_display .= '       <div class="col-lg-6 border-end d-flex pt-5 ps-5" >
            <div class="col-lg-6 col-md-6  col-sm-6  col-6  new-thumbnail" style="  ">
                <img src="'.FULL_BASE_URL.'uploads/new/'.$thumbnail_url.'" class="d-block w-100 rounded new-img" alt="Slide 3">
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-6 ">
                
                <div class="fw-bold border-start border-5 border-warning ms-3 ps-3 new-title-text"> '.$title.'</div>
                <div class="text-secondary pt-3 ms-3 new-text">'.$description.'</div>
              
                  <a href="'.FULL_BASE_URL.'news/'.$id.'" class="btn btn-outline-info mt-3 ms-3 ">More details</a>
            </div>   
            
        </div>';
    }





?>


