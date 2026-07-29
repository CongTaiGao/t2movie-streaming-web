<?php


?>
 
 <body class = "fade-appear bg-gradient-m" >
    


<div class="l2r-animate info-background" style="background-image: linear-gradient(to top, rgb(0, 0, 0) 10% , rgba(0, 0, 0, 0)) ,url(<?=FULL_BASE_URL ?>uploads/img/thumbnail/<?= $background?>); background-position: center; background-size:cover;">
<div class=" text-light bg-gradient-trasparent-m" >
    <div class=" text-light bg-content-lineshadow-top-m" >
 
    <!-- Thông tin chi tiết của phim -->
    <div class="container   padding-content-m">

                <div class="row ">
                    <?= $info1 ?>
                   
                </div>
    </div>
</div>



</div>


</div>
<div>

</div>
<div class="bg-content-lineshadow-bot-m text-light" style="">

    <div class=" section-container-sm">
        <!-- Thông tin trailer và mô tả phim -->
        <div class="row ">
            <?= $info2 ?>
    
            <!-- Các nội dung khác gần với phim hiện tại -->
            <h4 class="text-decoration-none responsive-text fade-appear mt-5 pt-5 fw-bold  ">RELATED CONTENTS</h4>
            <?= $relate_display ?>

        </div>
    </div>
</div>
</body>

            
