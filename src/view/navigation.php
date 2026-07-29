<?php


?>




<div class=" text-light stick-bar" > 



<!-- Navbar -->
<nav class="  navbar navbar-expand-lg  navbar-dark  shadow-sm" style = " background: linear-gradient(to bottom, rgba(0, 0, 0, 0.9) 90%, rgba(41, 196, 235, 0.6)) 30%;">
    <div class="container ps-2 pe-2">
    <div class="d-flex align-items-center justify-content-center justify-content-md-start ">

        <!-- Logo và tên trang web -->
        <a href="<?=FULL_BASE_URL?>" class=" d-flex justify-content-center " style="width: 32px; height: 32px; background-image: url(<?=FULL_BASE_URL ?>view/img/logo.png); background-size:cover;"></a>
        <a class="ms-2 mb-0  navbar-brand fw-bold text-light d-none d-lg-block" href="<?=FULL_BASE_URL?>" style="font-size: 32px;">T2MOVIES</a>

        
        <!-- Nút tối giản hiển thị cho chế độ điện thoại -->
        <button class="ms-4 navbar-toggler support-button-none-border" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsearch" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="bi bi-search "></span>
        </button>


        <!-- Nút sang trang danh mục -->
        <a class="nav-link text-light ms-3 me-3 " href = "<?=FULL_BASE_URL."category" ?>" >Browse</a>
        <!-- Nút sang trang tin tức -->
        <a class="nav-link text-light ms-3 me-3 d-none d-lg-block" href = "<?=FULL_BASE_URL."news" ?>" >News</a>
        <!-- Thanh tìm kiêm phim -->
        <form class="d-flex d-none d-lg-block" method="post" action="<?=FULL_BASE_URL."category" ?>" role="search">
            <input name="search" class="form-control me-2  search-bar-m rounded-pill "  type="search" placeholder="Search your movie name here!" aria-label="Search">
        </form>
    </div>
        <div class="d-flex align-items-center mb-2 ">
            <!-- hiển thị phần giới thiệu trang web -->
            <a class="nav-link text-light me-3 d-none d-lg-block" href = "#" data-bs-toggle="modal" data-bs-target="#aboutModal">About</a>
            <!-- hiển thị nút đăng nhập hoặc chuyển đến trang hồ sơ nếu đã đăng nhập -->
            <?= $acc_show ?>

        <button class="navbar-toggler support-button-none-border" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>


        </div>
        
    </div>
    
    </nav>
 <div   class="">
    <!-- Sử dụng khi ở chế độ điện thoại -->
    <div class="justify-content-end d-flex align-items-end text-end">
    <div class=" collapse navbar-collapse bg-dark d-lg-none " id="navbarSupportedContent">
        <div class="  ">
            <?php
                if($log_out_hide != ''){
                    echo $log_out_hide;
                }
                if($sign_hide != ''){
                    echo $sign_hide;
                }
                ?>
            <!-- Nút sang trang tin tức -->
            <a class=" nav-link text-light mb-1 me-3 mt-1" href = "<?=FULL_BASE_URL."news" ?>">News</a>
            <!-- hiển thị phần giới thiệu trang web -->
            <a class=" nav-link text-light mb-1 me-3 " href = "#" data-bs-toggle="modal" data-bs-target="#aboutModal">About</a>
       

        </div>
        </div>  
</div>

<div class=" collapse navbar-collapse  d-lg-none " id="navbarsearch">
            <form class="d-flex pt-5  section-container-sm" method="post" action="<?=FULL_BASE_URL."category" ?>" role="search">
                <input name="search" class="form-control  search-bar-m-mobile rounded-pill "  type="search" placeholder="Search your movie name here!" aria-label="Search">
            </form>
        </div>
</div>


</div>


<!-- Hiển thị hộp thoại giới thiệu web sau khi click vào about trên thanh nav -->
<div class="modal fade " id="aboutModal" tabindex="-1" aria-labelledby="aboutModalLabel" aria-hidden="true">
          <div class="modal-dialog  modal-lg pt-5">
            <div class="modal-content">
              <div class="modal-header bg-black" style ="">
                <h5 class="modal-title Bold text-light" id="aboutModalLabel">About</h5>
                <button type="button" class="btn-close " data-bs-dismiss="modal" aria-label="Đóng"></button>
              </div>
                  <div class="modal-body  bg-gradient-m text-light">
                        <?= $gt_display ?>
                
                  </div>
              <div class="modal-footer bg-black text-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>

