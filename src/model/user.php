<?php


// Tạo tài khoản mới
function user_add($username, $password, $email){
    $sql = "INSERT INTO users(username, email, password) VALUES (?,?,?)";
    $hashedpass = password_hash($password, PASSWORD_DEFAULT);

    pdo_execute($sql, $username, $email, $hashedpass);

}


// Lấy thông tin đăng nhập
function get_user($username){
    $sql = "SELECT * FROM users where username = ? LIMIT 1";
    return pdo_query_one($sql, $username);
}

// Lấy thông tin dựa vào emai;
function get_user_byemail($email){
    $sql = "SELECT * FROM users where email = ? LIMIT 1";
    return pdo_query_one($sql, $email);
}

// Tạo Profile sau khi đăng ký thành công
function profile_add($username){
    $user = get_user($username);
    extract($user);
    $sql = "INSERT INTO profiles(user_id, profile_name) VALUES (?,?)";
    pdo_execute($sql, $id, $username);

}


// Thay đổi mật khẩu
function pass_change($password, $id){
    $hashedpass = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE users
    SET password = ?
    WHERE id = ?";
    pdo_execute($sql, $hashedpass, $id);
}


//  Cập nhật thông tin cá nhân của tài khoản
function update_info_pro($name, $id){
    $sql = "UPDATE profiles
    SET profile_name = ?
    WHERE user_id = ?";
    pdo_execute($sql, $name, $id);
}


// cập nhật email tài khoản
function update_info_use($email, $id){
    $sql = "UPDATE users
    SET email = ?
    WHERE id = ?";
    pdo_execute($sql, $email, $id);
}


// Kiểm tra thông tin đăng nhập có hợp lệ
function CheckLogin($email,$pass)
{ 
    $DBH=connect(); 
    $query="
    SELECT * FROM admin
    where email='$email'
    AND password='$pass'
    ";
    $STH = $DBH->query($query);
    $rows_affected = $STH->rowCount();  
    if ($rows_affected == 0)
    {
        return false;
    }
    return true;
}

// Lấy thông tin đăng nhập theo id để tạo phiên 
function get_session_user($id){
    $sql="Select * from users where id = ?";
    return pdo_query_one($sql, $id);
}


// Kiểm tra xác thực tài khoản
function checkuser($username, $password_input){
    $sql ="Select * from users where username=?";
    $info = pdo_query_one($sql, $username);
    if(!empty($info)){
        extract($info);
        if(password_verify($password_input, $password)){
            return pdo_query_one($sql, $username);
        }

    }
    return null;
}



// Lấy các thông tin cá nhân của tài khoản theo id
function get_profile_info($id){
    $sql = "SELECT * FROM profiles WHERE user_id = ".$id." LIMIT 1";
    return pdo_query($sql);
}


// Lấy id thông tin cá nhân của người dùng
function get_profile_id($id){
    $sql = "SELECT id FROM profiles WHERE user_id = ".$id." LIMIT 1";
    return pdo_query($sql);
}


// Cập nhật ảnh đại diện tài khoản
function update_avt($id, $avatar){
    // $sql = "UPDATE users SET avatar_url = ? WHERE id = ? ;";
    $sql = "UPDATE profiles SET avatar_url = ? WHERE user_id = ?";
    pdo_execute($sql, $avatar, $id);
}


// Lấy danh sách lịch sử xem phim theo id tài khoảng người dùng
function get_history($id){
    $sql = "SELECT * FROM watch_history p JOIN movies m ON p.movie_id = m.id where p.profile_id = ".$id." ORDER BY p.last_watched DESC";
    return pdo_query($sql);
}


// Cập nhật lịch sử xem phim
function update_history($id, $id_movie){
    $sql = "INSERT INTO watch_history (profile_id, movie_id) VALUES (?,?)";

    pdo_execute($sql, $id, $id_movie);
}


?>