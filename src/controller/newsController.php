
<?php

    // Lấy danh sách các tin tức
    $new_display = '';
    $tintuc = get_new(0);
    foreach($tintuc as $tt2){
        extract($tt2);
        $new_display .= '       <div class="col-lg-6 border-end d-flex pt-5 ps-5" >
            <div class="col-lg-6 col-md-6  col-sm-6  col-6 new-thumbnail" style="  ">
                <img src="'.FULL_BASE_URL.'uploads/new/'.$thumbnail_url.'" class="d-block w-100 rounded new-img" alt="Slide 3">
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6  col-6">
                
                <div class="fw-bold border-start border-5 border-warning ms-3 ps-3 new-title-text">'.$title.'</div>
                <div class="text-secondary pt-3 ms-3 new-text">'.$description.'</div>
              
                  <a href="'.FULL_BASE_URL.'news/'.$id.'" class="btn btn-outline-info mt-3 ms-3 ">More details</a>
            </div>   
            
        </div>';
    }


    // Lấy thông tin chi tiết của tin tức
    $tt = get_new_byid($idtt);
    if(!empty($tt))
        extract($tt);

    $background = FULL_BASE_URL."uploads/new/".$thumbnail_url;

?>

