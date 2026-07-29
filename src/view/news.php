
<?php

?>


<?php
// Nếu không có id sẽ chuyển đến danh mục tin tức tổng quát, ngược lại xem chi tiết tin tức
if (!empty($tt)){
echo '<body class="fade-appear " style="background-size: cover;  background-position: center; background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('.$background.');">
    <div class="row newdetail-container rounded ">


    <div class="col-lg-12 ">

        <h2 class="pt-5 ps-lg-5 pe-lg-5 mt-lg-5 ms-lg-5 me-lg-5 ps-3 pe-3">'. $title .'</h2>
        <i class="pe-lg-5 me-lg-5 ms-lg-5 ps-lg-5 ps-3 pe-3  text-secondary">Date created: '.$dateupload.'</i><span  class="   ">Source by: '.$source.'</span><br>
        <a href="'.$link.'" target="_blank" class="pe-lg-5 me-lg-5 ms-lg-5 ps-lg-5 ps-3 pe-3  text-primary ">'. $link.'</a>
        
        <div class="pe-5 me-5 ms-5 ps-5 mt-3  border-top"></div>
        <div class="card bg-dark text-white p-lg-5 m-lg-5 p-4 m-2 min-vh-100  ">
            <div class ="row newdetail-content">
                '.$description.'
                
        </div>
    </div>
    </div>
</div>
</body>';
}
else{
    echo '
    <body class ="bg-gradient-m fade-appear " >


    <div class = "text-light section-container-sm ">
        <h4 class="d-flex text-decoration-none responsive-text fade-appear mb-1 justify-content-center align-items-center pb-3 fw-bold pt-5"  ><span class=" border-5  border-info border-start ps-3 pe-3 border-end"> NEWS</span></h4>

        <div class="row pt-5  slideup">
            '.$new_display.'

        </div>
    </div>


    </body>
';
}
?>

