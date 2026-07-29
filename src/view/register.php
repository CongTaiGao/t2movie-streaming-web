

<div style="background-size: cover;  background-position: center; background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.8)), url('view/img/background.jpg');">
    <div class=" fade-appear container vh-100 d-flex justify-content-center align-items-center text-light"  >
        <div  style="width: 350px;" >

            <div class="modal-body bg-dark rounded p-3" >
                <a href="<?=FULL_BASE_URL?>">
                    <div class="text-center">
                        <img src="view/img/logo.png" class="img-fluid" style="width:32px; heigh:32px" alt="Hình ảnh">
                    </div>
                </a>
                <h3 class="text-center mb-4 mt-3" >Create Account</h3>

                <?php
                    // Thông báo lỗi
                    if((isset($_SESSION['alert']))&&($_SESSION['alert']!="")){
                            echo "<div class='alert alert-danger'>".$_SESSION['alert']."</div>";
                            unset($_SESSION['alert']);
                    }
                ?>
                <!-- Form đăng ký tài khoản -->
                <form method="post" action="<?=FULL_BASE_URL."add" ?>">

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input name="name" type="text" class="form-control" id="username" placeholder="Type your username" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input name="pwd" type="password" class="form-control" id="password" placeholder="Type your password" required></div>


                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input name="email" type="email" class="form-control" id="email" placeholder="Type your email" required>
                </div>

  
                <div class="d-grid mb-3 mt-5">
                    
                        <button type="submit" class="btn text-light" style = "background: linear-gradient(to right, #29bbff, #25adfc);">
                                REGISTER
                        </button>
                 
                </div>
                </form>
                    <!-- Chuyển sang đăng nhập -->
                <div class="text-center ">
                    <a  href="<?= FULL_BASE_URL."login"?>" class="nav-link text-decoration-none" >Have an account? Login!</a>
                </div>        
            </div>

        </div>
    </div>
</div>


