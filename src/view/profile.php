<?php


?>






<body class ="bg-gradient-m  " >
<div class="row profile-container display-wrapper mt-3 mb-3">

        <div class="col-lg-2 col-sm-12">
    <!-- Thanh nav điều phối các mục -->
    <div class="profile-bar">
        <h4 class="text-center  ">Settings</h4>
        
        <a href="#" class="active" id="acc_select" onclick="showProfile('acc_card')" >Account</a>
        <a href="#" id="his_select" onclick="showProfile('his_card')">Watch history</a>

    </div>
    </div>
    

    <div class="col-lg-10 col-sm-12 "  id="acc_card">
    <div class=" pt-3 ">
        <form method="post" action="" enctype="multipart/form-data">
            <!-- Thông tin tài khoản -->
        <h2>Account</h2>

        <div class="card bg-dark text-white p-3">
            <div class ="row">
            <div class="col-lg-8  col-md-8 col-sm-8">

            <!-- Nhánh ở account hiển thị và chỉnh sửa thông tin cơ bản -->

            <h5 class="mb-3 ">Account Information</h5>
            <!-- Thông báo trạng thái -->
            <?php 
                if($error_info != ''){
                    echo '<div class="alert alert-danger">'.$error_info.'</div>';
                }
                else if ($success_info != ''){
                    echo '<div class="alert alert-success">'.$success_info.'</div>';
                }
            ?>
            <!-- Thông tin hồ sơ -->
                <label class="profile-label">Profile name</label>    
            <div class="">

                    
                    <input name="change_name" type="text" value="<?= $pro_name?>" class="fade-appear underline-input profile-text fw-bold" placeholder="Change name">
      
                <span class="underline"></span>
            </div>

            <label class="profile-label">Email</label>    
            <div class="">
  
                    
                    <input name="change_mail" type="email" value="<?= $email_pro ?>" class="fade-appear underline-input profile-text fw-bold" placeholder="Change email">

                <span class="underline"></span>
            </div>
            </div>
            <!-- Thay đổi ảnh đại diện -->
            <div class="col-lg-4  col-md-4 col-sm-4 avatar-sm-center" >

           
                    <a href="#" id="upload-ico" onclick="change_avt()">
                    <div class="avatar-container " >
                        <img src="<?= FULL_BASE_URL.$avatar?>" alt="avt" id="pre_avt">
                        <i class="bi bi-pen edit-icon"></i>
    
                    </div>
                    
                    </a>
                    <input name="avatarinput" type="file" id="upload-avt" enctype="multipart/form-data" style="display: none; " >

                    
                
             

            </div>
            </div>
          

        </div>
        <div class="save-taskbar">
            <button class="btn btn-success me-2" type="submit">Save changes</button>
            <button class="btn btn-secondary" type="reset">Cancel</button>
        </div>
        </form>
        <!-- Nhánh ở account chỉnh sửa thông tin bảo mật -->
        <div class="card bg-dark text-white p-3 mt-3">
            <h5>Account Security</h5>
            
            <p>Password <span ><a href="#" class="text-warning" id="editBtn" onclick="change_pass()">Edit</a></span></p>
            <!-- Thông báo trạng thái  -->
            <?php 
                if($error_pass != ''){
                    echo '<div class="alert alert-danger">'.$error_pass.'</div>';
                }
                else if ($success_pass != ''){
                    echo '<div class="alert alert-success">'.$success_pass.'</div>';
                }
            ?>
            <!-- biểu mẫu đổi mật khẩu -->
            <div id="passwordFields" class="pass-hidden">
                <form method="post">
                  
                    <div class="mb-3">
              
                            
                            <input name="new_pass" type="password"  class="underline-input profile-text fw-bold pass-field" placeholder="New password">
       
                        <span class="underline"></span>
                    </div>
                  
                    <div class="mb-3">
                 
                            
                            <input name="confirm_pass" type="password" class="underline-input profile-text fw-bold pass-field" placeholder="Confirm password">
                     
                        <span class="underline"></span>
                    </div>
                    <button type="submit" class="btn btn-success">Update</button>
                </form>
            </div>

        </div>

        </div>
    </div>

    <!-- Lịch sử xem phim của tài khoản -->
    <div class="col-lg-10 " id="his_card">
    <div class=" pt-3 ">
        <form method="post">
        <h2>Watch History</h2>
        <!-- Danh sách lịch sử -->
        <div class="card bg-dark text-white p-3 scroll-his"  style="height: 100vh; overflow-y: auto">
            <?php foreach($history as $his){
                extract($his);
                echo '<div class ="row border-bottom pb-2 pt-2 slideup">
                <div class="col-lg-2  col-md-2 col-sm-2 col-5">
                    <img src="'.FULL_BASE_URL.'uploads/img/poster/'.$poster_url.'" alt="Movie Poster" class="align-item-right" style="border-radius: 8px; width: 100%; height: 100%;" id="poster">
                    
                </div>
                    <div class="col-lg-5  col-md-5 col-sm-5 col-5">
                    <h5 class="mb-3 " style=" display: -webkit-box; -webkit-line-clamp: 4;    -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; ">'.$title.'</h5>
                    <div class = "mb-3 fw-bold">Last Watched: <span class="text-secondary">'.$last_watched.'</span></div>
                    <a href="'.FULL_BASE_URL.'watch/'.$id.'"class="btn btn-success play-area " ><i class= "bi bi bi-repeat play-icon play-button" ></i></a>
                </div>
                </div>';
            }
            ?>

        </div>
        
        </div>
    </div>
    </div>

    </div>


</div>





<script src="<?= FULL_BASE_URL ?>view/js/myjs3.js" defer></script>
</body>
