<?php

?>



<body>
<div class="">
    <div  class="login-bg" style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.8)), url('view/img/background.jpg');" >
        <div class="  container vh-100 d-flex justify-content-center align-items-center "  >
            <div  style="width: 350px;" >

                <div class="modal-body bg-dark text-light  rounded p-3" >
                    <a href="index.php">
                        <div class="text-center">
                            <img src="view/img/logo.png" class="img-fluid" style="width:64px; " alt="Hình ảnh">
                        </div>
                    </a>
                    <h3 class="text-center mb-4 mt-3" >Management System</h3>

                    <!-- Biểu mẫu điền thông tin đăng nhập -->
                    <form method="post" action="">

                    <div class="mb-3">
                        <label for="username" class="form-label ">Admin</label>
                        <input name="name" type="text" class="form-control" id="username" placeholder="Enter admin name" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input name="pwd" type="password" class="form-control" id="password" placeholder="Enter password" required></div>

    
                    <div class="d-grid mb-3 mt-5">
                        <?php
                            if (!empty($error)) {
                                echo "<div class='alert alert-danger'>$error</div>";
                            }
                        ?>
                        <button type="submit" class="btn text-light" style = "background: linear-gradient(to right, #29bbff, #25adfc);">
                            LOGIN
                        </button>
                    </div>
                    </form>


                </div>

            </div>
        </div>
    </div>
</div>

<!-- Footer cho trang đăng nhập -->
<footer class="" >
    <div class = "bg-black text-secondary " > 
        <div class="container ">
            <div class="row text-center text-md-start ">
       
            <div class="col-md-4 mb-4 mt-5 ">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-3">
                <div class=" d-flex justify-content-center align-items-center" style="width: 32px; height: 32px; background-image: url(<?= FULL_BASE_URL ?>view/img/logo.png); background-size:cover;">
  
                </div>
                <h5 class="ms-2 mb-0 fw-bold text-light " style="font-size: 32px;">T2MOVIES</h5>
                </div>
                <div class="d-flex justify-content-center justify-content-md-start gap-3">
                <a target = "_blank" href="https://www.facebook.com/it254" class=""><i class="bi bi-facebook text-light"></i></a>
                <a target = "_blank" href="https://github.com/strikepolar" class=""><i class="bi bi-github text-light"></i></a>
                <a target = "_blank" href="https://discord.com/" class=""><i class="bi bi-discord text-light"></i></a>
                </div>
                <small class="d-block mt-3 ">@2025 by Cao Thong Thai </small>
            </div>
        

            <div class="col-md-4 mb-4 mt-5">
                <h5 class="mb-3 ">Legal & Safety</h5>
                <ul class="list-unstyled">
                <li><a   href="#" class="nav-link text-decoration-none">Terms of use</a></li>
                <li><a   href="#" class="nav-link text-decoration-none">Privacy Policy</a></li>
                <li><a href="#" class="nav-link text-decoration-none">Cookie Preferences</a></li>
                </ul>
            </div>
        
    
            <div class="col-md-4 mt-5">
                <h5 class="mb-3 ">Support</h5>
                <ul class="list-unstyled">
                <li><a href="#" class="nav-link text-decoration-none">Forums</a></li>
                <li class=" ">
                    <i class="me-2 bi bi-phone"></i>
                    0865578725
                </li>
                <li class=" ">
                    <i class="me-2 bi bi-envelope"></i>
                    52300254@student.tdtu.edu.vn
                </li>
                </ul>

            </div>
            
            </div>
            
            <div class="text-center mt-1 ">
                <!-- <small>Lap trinh Web Buoi 5 HK2/2024-2025 - Bai tap Bootstrap - V1.3.020325 (Website chỉ mang tính chất minh họa)</small> -->
            </div>
            
        </footer>