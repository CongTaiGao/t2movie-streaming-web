
    

    <div class="main-header d-flex justify-content-between align-items-center">
        <div class="d-flex">

            <!-- Nút thu/xổ thanh công cụ ở chế độ di động  -->
              <button class="btn btn-default-primary btn-sm d-md-none text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="fas fa-bars"></span>
              </button>

              <!-- Nút phong/thu nhỏ thanh công cụ bên trái  -->
              <button id="toggleSidebarBtn" class="btn btn-default-primary btn-sm d-none d-md-block text-white" type="button">
                <i class="fas fa-bars"></i>
                </button>
            

            <!-- Logo và tên thương hiệu -->
            <a href="index.php"><img class="brand-icon " src="view/img/logo.png" alt="Brand Logo"></a>
            <a class="ms-2 mb-0  navbar-brand fw-bold text-light d-none d-lg-block" href="index.php" style="font-size: 32px;">T2MOVIES - Admin</a>

        </div>



  
      

        <div class="d-flex align-items-center">
  

          
          
      
 
          
      
          <!-- Biểu tượng bánh răng -->
          <div class="dropdown me-3">
          <a href="#" class="btn btn-outline-secondary btn-sm border-0"  id="settingDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-cogs"></i>
          </a>

       
          <!-- Các option ở biểu tượng bánh răng -->
          <ul class="dropdown-menu dropdown-menu-end nb-animated-dropdown" aria-labelledby="settingDropdown">
            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#passModal">Change password</a></li>
            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#usernameModal">Change login name</a></li>
          </ul>
        </div>

   
      
          <!-- Logout Button  -->
          <a href="model/logout.php" class="btn btn-outline-danger btn-sm me-3 border-0">
            <i class="fas fa-sign-out-alt"></i>
          </a>
      

   
        </div>
      </div>

      <!-- Hộp pop biểu mẫu thay đổi mật khẩu quản trị -->
      <div class="modal fade " id="passModal" tabindex="-1" aria-labelledby="passModalLabel" aria-hidden="true">
      <div class="modal-dialog   container vh-100 d-flex justify-content-center align-items-center" style="width: 350px; border-radius: 10px;">
        <div class="modal-content bg-dark">
  
          <div class="modal-body" >
              <h3 class="text-center mb-4 text-white header">CHANGE PASSWORD</h3>
              <form>
  
                <div class="mb-3">
                  <label for="newpass" class="form-label text-white">New password</label>
                  <input name="npass" type="password" class="form-control" id="newpass" placeholder="Enter new password" required>
                </div>
  
                <div class="mb-3">
                  <label for="confirmpass" class="form-label text-white">Confirm password</label>
                  <input name="cfpass" type="password" class="form-control" id="confirmpass" placeholder="Enter password" required></div>
  
                <div id="errorpass"></div>
                <div class="d-grid mb-3">
                  <button id="changepass" type="button" class="btn text-light" style = "background: linear-gradient(to right, #026830, #06bb15);">
                    CHANGE
                  </button>
                </div>
              </form>
    
          </div>
  
        </div>
      </div>
    </div>


    <!-- Hộp pop biểu mẫu thay đổi tên đăng nhập trang quản trị -->
    <div class="modal fade " id="usernameModal" tabindex="-1" aria-labelledby="usernameModalLabel" aria-hidden="true">
      <div class="modal-dialog   container vh-100 d-flex justify-content-center align-items-center" style="width: 350px; border-radius: 10px;">
        <div class="modal-content bg-dark">
  
          <div class="modal-body" >
              <h3 class="text-center mb-4 header text-white">CHANGE LOGIN NAME</h3>
              <form>
  
                <div class="mb-3">
                  <label for="newpass" class="form-label text-white">New username</label>
                  <input name="newname" type="text" class="form-control" id="newname" placeholder="Enter your new name" required>
                </div>

  
                <div id="errorlogname"></div>
                <div class="d-grid mb-3">
                  <button id="changlogname" type="button" class="btn text-light" style = "background: linear-gradient(to right, #026830, #06bb15);">
                    CHANGE
                  </button>
                </div>
              </form>
    
          </div>
  
        </div>
      </div>
    </div>


        <!-- Chế độ điện thoại -->
       <div class="collapse navbar-collapse bg-light ps-3 pt-3 pb-3  d-md-none" id="navbarNav">
        <!-- Thanh menu xổ ra khi ở chế độ màn hình nhỏ, điện thoại -->
      <a href="index.php?page=view" class="nav-link"><i class="fa-solid fa-eye"></i> <span class="nav-text">Client view</span></a>
      <a href="index.php?page=dashboard" class="nav-link"><i class="fas fa-tachometer-alt"></i> <span class="nav-text">Dashboard</span></a>
      <a href="index.php?page=movies" class="nav-link"><i class="fa fa-forward "></i> <span class="nav-text">Movie data</span></a>
      <a href="index.php?page=genres" class="nav-link"><i class="fa fa-tag "></i> <span class="nav-text">Movie genres</span></a>
      <a href="index.php?page=episodes" class="nav-link"><i class="fa-solid fa-whiskey-glass"></i><span class="nav-text">Series data</span></a>
         <a  href="index.php?page=broadcast" class="nav-link"><i class="fa-solid fa-square-rss"></i><span class="nav-text">Movie advertisement</span></a>
      <a href="index.php?page=movielist" class="nav-link"><i class="fa fa-th-large "></i> <span class="nav-text">Movie list</span></a>
      <a href="index.php?page=users" class="nav-link"><i class="fa fa-users"></i> <span class="nav-text">Accounts</span></a>
        <a  href="index.php?page=reviews" class="nav-link"><i class="fa fa-star"></i> <span class="nav-text">Reviews</span></a>
      <a  href="index.php?page=new" class="nav-link"><i class="fa-solid fa-newspaper"></i> <span class="nav-text">News edit</span></a>
         <a  href="index.php?page=introedit" class="nav-link"><i class="fa fa-globe"></i> <span class="nav-text">Intro edit</span></a>
          <a  href="#" class="nav-link" onclick="CKFinder.popup(); return false;"><i class="fas fa-tools"></i><span class="nav-text">CKFinder folder</span></a>
      </div>

       
      
      <!-- Thanh điều hướng bên trái ở màn hình rộng, máy tính -->
  <div class="layout-container">
    <div class="sidebar d-flex flex-column p-2 pt-3 d-none d-md-block" id="sidebar">
      <a href="index.php?page=view" class="nav-link"><i class="fa-solid fa-eye"></i> <span class="nav-text">Client view</span></a>
      <a href="index.php?page=dashboard" class="nav-link"><i class="fas fa-tachometer-alt"></i> <span class="nav-text">Dashboard</span></a>
      <a href="index.php?page=movies" class="nav-link"><i class="fa fa-forward "></i> <span class="nav-text">Movie data</span></a>
      <a href="index.php?page=genres" class="nav-link"><i class="fa fa-tag "></i> <span class="nav-text">Movie genres</span></a>
      <a href="index.php?page=episodes" class="nav-link"><i class="fa-solid fa-whiskey-glass"></i><span class="nav-text">Series data</span></a>
         <a  href="index.php?page=broadcast" class="nav-link"><i class="fa-solid fa-square-rss"></i><span class="nav-text">Movie advertisement</span></a>
      <a href="index.php?page=movielist" class="nav-link"><i class="fa fa-th-large "></i> <span class="nav-text">Movie list</span></a>

      <a href="index.php?page=users" class="nav-link"><i class="fa fa-users"></i> <span class="nav-text">Accounts</span></a>
        <a  href="index.php?page=reviews" class="nav-link"><i class="fa fa-star"></i> <span class="nav-text">Reviews</span></a>
        <a  href="index.php?page=new" class="nav-link"><i class="fa-solid fa-newspaper"></i> <span class="nav-text">News edit</span></a>
     
       <a  href="index.php?page=introedit" class="nav-link"><i class="fa fa-globe"></i> <span class="nav-text">Intro edit</span></a>
            <a  href="#" class="nav-link" onclick="CKFinder.popup(); return false;"><i class="fas fa-tools"></i><span class="nav-text">CKFinder folder</span></a>


      <!-- <a href="#" class="nav-link"><i class="fas fa-th"></i> <span class="nav-text">Apps</span></a> -->
      <div class="text-secondary nav-text">@2025 - Cao Thong Thai</div>
    </div>

    <div class="content" id="mainContent">
    

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->

<script src="view/js/navbar.js"></script>

