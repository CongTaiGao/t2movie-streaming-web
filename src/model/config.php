<?php

    // Hàm kết nối đến cơ sở dữ liệu thông qua PDO
    function connect()
    {
        $host = "localhost";
        $dbname = "t2movies";
        $username = "root";
        $password = "";
        $options = array(
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            );
        $DBH = new PDO("mysql:host=$host;dbname=$dbname",$username, $password,$options);
        return $DBH;
    }


    // Định nghĩa các đường dẫn động để SEO URL và tăng tính linh hoạt khi thay đổi vị trí trang web
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $scriptName = dirname($_SERVER['SCRIPT_NAME']);
    $basePath = rtrim($scriptName, '/\\'); 
    
    define('BASE_URL', $protocol. $host);               

    define('FULL_BASE_URL', $protocol . $host . ($basePath ? '/' . $basePath : '') . '/');

?>
