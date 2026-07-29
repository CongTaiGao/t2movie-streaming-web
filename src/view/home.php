<?php



?>






<body class ="bg-gradient-m fade-appear " >



                 
<!-- Phần quảng cáo phim -->
<div class="text-light ">
    <div class="">
    <div id="videoCarousel" class="carousel slide carousel-fade shadow-banner  container-banner"  data-bs-ride="carousel" data-bs-interval="10000" data-bs-pause="false" >
            <div class="carousel-inner" style="">
                <?= $trailer_display ?>
                
            </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#videoCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#videoCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
        </div>
    </div>
</div>



<!-- Phần tin tức -->
<div class = "text-light section-container-sm ">
    <h4 class="d-flex text-decoration-none responsive-text fade-appear mb-1 justify-content-center align-items-center pb-3 fw-bold pt-5"  ><span class=" border-5  border-info border-start ps-3 pe-3 border-end"> NEWS</span></h4>

    <div class="row pt-5 scroll-new " data-aos="fade-left" data-aos-easing="ease-in-out"  data-aos-duration="1200">
        <?= $new_display ?>

    </div>

    <div>
    <!-- Phần các nội dung phim trưng bày -->
    <div class="mt-5 "  >


        <?=$content_display; ?>
        
        

    </div>


</div>

</div>


</body>
