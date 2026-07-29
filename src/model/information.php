<?php
    require_once "pdo.php";

    // Lấy thông tin giới thiệu website
    function get_about(){
        $sql = "SELECT  * FROM about LIMIT 1";

        return pdo_query($sql);
        
    }

?>