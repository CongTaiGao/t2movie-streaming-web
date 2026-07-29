<?php
    // Hàm trả về kết nối đến cơ sở dữ liệu
    function connect()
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

    // Địa chỉ động để SEO URL
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $scriptName = dirname($_SERVER['SCRIPT_NAME']);
    $basePath = rtrim($scriptName, '/\\'); 
    
    define('BASE_URL', $protocol. $host);               

    define('FULL_BASE_URL', $protocol . $host . ($basePath ? '/' . $basePath : '') . '/');
?>