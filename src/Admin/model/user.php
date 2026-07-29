<?php
    function acc_connect()
    {
        $host = "localhost";
        $dbname = "t2movies";
        $username = "root";
        $password = "";

        $DBH = new mysqli($host, $username, $password, $dbname);
        if ($DBH->connect_error) {
            die("Connection failed: " . $DBH->connect_error);
        }
        return $DBH;
    }
 
    
    // Xac thuc nguoi dung dang nhap
    function login($username, $password)
    {
        $conn = acc_connect();
        $sql = "select * from admin where username = ?";

        $stm = $conn->prepare($sql);
        $stm->bind_param('s', $username);
        if(!$stm->execute()) return 'Can\'t login, please contact your admin';

        $result = $stm->get_result();
        if($result->num_rows !== 1) return 'Can\'t login, invalid username or password';

        $data = $result->fetch_assoc();
        $hashed = $data['password'];

        if (!password_verify($password, $hashed)) return 'Can\'t login, invalid password';

        $_SESSION['user'] = $data['fullname'];
        return true;

    }

    // Kiem tra tinh hop le mat khau thay doi
    if(isset($_POST['npass']) && isset($_POST['cfpass'])){
        if(strlen($_POST['npass']) < 6){
            echo "<div class='alert alert-danger' style='margin-top; 500px'>Mật khẩu phải dài tối thiểu 6 ký tự</div>";
            
        }
        elseif($_POST['npass'] != $_POST['cfpass']){
            echo "<div class='alert alert-danger' style='margin-top; 500px'>Mật khẩu không trùng khớp</div>";
            
        }
        else{
            echo "<div class='alert alert-success' style='margin-top; 500px'>Cập nhật mật khẩu thành công</div>";
            $result = reset_password($_POST['npass']);
        }
    }

    // Kiem tra tinh hop le ten dang nhap thay doi
    if(isset($_POST['nname'])){
        $newname = $_POST['nname'];
        if(empty(trim($newname))){
            echo "<div class='alert alert-danger' style='margin-top; 500px'>Tên đăng nhập không được trống</div>";
        }
        else{
            echo "<div class='alert alert-success' style='margin-top; 500px'>Cập nhật tên đăng nhập thành công</div>";
            $result = reset_username($newname);
        }

    }

    // Thay doi ten dang nhap
    function reset_username($username){
        $sql = "update admin set username = ?";
        $conn = acc_connect();
        $stm = $conn->prepare($sql);
        $stm->bind_param('s', $username);
        if($stm->execute()) return true;

        return $stm->error;
    }

    // Thay doi mat khau
    function reset_password($password){
        $sql = "update admin set password = ?";
        $conn = acc_connect();
        $stm = $conn->prepare($sql);
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stm->bind_param('s', $hashed);
        if($stm->execute()) return true;

        return $stm->error;

    }

    


?>