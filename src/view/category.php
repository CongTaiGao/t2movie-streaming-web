<?php

    
  
?>

<body class = "fade-appear " style="background-image: linear-gradient(to top, rgb(0, 0, 0) 10%, rgba(0, 0, 0, 0.8)) ,url(<?= FULL_BASE_URL ?>view/img/categorybackground.jpg); background-position: center; background-size:cover;">

<div class="section-container-sm">
    <!-- Thanh danh mục cho chế độ điện thoại và các thiết bị nhỏ khác -->
<button class="ms-4 navbar-toggler support-button-none-border text-light d-lg-none " type="button" data-bs-toggle="collapse" data-bs-target="#filter" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <i class="bi bi-filter filter-size"></i>
    </button>
<div class="justify-content-end d-flex align-items-end ">
    <div class=" collapse navbar-collapse  d-lg-none  ps-3" id="filter">
        <div class="  ">
            <?= $cate_mobi ?>
    
        </div>
        </div>  
</div>

<nav class="navbar navbar-expand-lg navbar-light d-flex justify-content-center align-items-center " >

<div class=" h5 " >
    <!-- Các danh mục hiện có cho người dùng lựa chọn -->
    <div class = " " >

        <?= $category_list ?>


    </div>

</div>
</nav>

<div class=" text-light display-wrapper " >
        <?php 
            // Sau khi người dùng tìm kiếm và không có nội dung trùng khớp từ khóa
            if(isset($_GET['notfound'])&& ($_GET['notfound'] != "")) echo "<div class='text-light h4 text-center'>".$_GET['notfound']."</div>";
        ?>
        <!-- Hiển thị các nội dung theo danh mục đã chọn -->
    <?= $list_video ?>
</div>
</div>

</div>
<div >
</div>
</body>
