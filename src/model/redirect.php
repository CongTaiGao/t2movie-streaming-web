
<?php

    //SEO URL, Di chuyen nguoi dung den dia chi trang than thien 
    //Vi du: localhost/index.php?page=category -> localhost/category ; localhost/index.php?page=login -> localhost/login


    //index.php?page=content&idcontent=$ (Trang chi tiet phim)
    if (isset($_GET['page']) && $_GET['page'] === 'content' && isset($_GET['idcontent'])) {
        $id = (int)$_GET['idcontent'];
        $newUrl = "/content/$id"; 

        if (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {
            header("Location: $newUrl", true, 301);
            exit();
        }
    }
    //index.php?page=watch&id_watch=$ (Trang xem phim)
    else if (isset($_GET['page']) && $_GET['page'] === 'watch' && isset($_GET['id_watch'])) {
        $id = (int)$_GET['id_watch'];
        $newUrl = "/watch/$id"; 

        if (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {
            header("Location: $newUrl", true, 301);
            exit();
        }
    }
    //index.php?page=news (Trang tin tuc)
    else if (isset($_GET['page']) && $_GET['page'] === 'news') {
   
        $newUrl = "/news";

        if (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {
            header("Location: $newUrl", true, 301);
            exit();
        }
    }
    //index.php?page=category&type=$ (Trang danh muc)
    else if (isset($_GET['page']) && $_GET['page'] === 'category' && isset($_GET['type'])) {
        $id = (int)$_GET['type'];
        $newUrl = "/category/$id"; 

        if (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {
            header("Location: $newUrl", true, 301);
            exit();
        }
    }
    //index.php?page=category (Trang danh muc)
    else if (isset($_GET['page']) && $_GET['page'] === 'category') {
   
        $newUrl = "/category";

        if (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {
            header("Location: $newUrl", true, 301);
            exit();
        }
    }

    //index.php?page=login (Trang dang nhap)
    else if (isset($_GET['page']) && $_GET['page'] === 'login') {
   
        $newUrl = "/login";

        if (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {
            header("Location: $newUrl", true, 301);
            exit();
        }
    }
    //index.php?page=account (Trang ho so nguoi dung)
    else if (isset($_GET['page']) && $_GET['page'] === 'account') {
   
        $newUrl = "/account";

        if (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {
            header("Location: $newUrl", true, 301);
            exit();
        }
    }
    //index.php?page=register (Trang dang ky)
    else if (isset($_GET['page']) && $_GET['page'] === 'register') {
   
        $newUrl = "/register";

        if (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {
            header("Location: $newUrl", true, 301);
            exit();
        }
    }
    else if (isset($_GET['page']) && $_GET['page'] === 'add');
    else if (isset($_GET['page']) && $_GET['page'] === 'logout');
    else if (isset($_GET['page']) && $_GET['page'] === 'checklg');
    //index.php (Trang chu)
    else{
        $newUrl = "/";

        if (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {
            header("Location: $newUrl", true, 301);
            exit();
        }
    }
?>