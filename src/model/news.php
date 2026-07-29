<?php
    require_once "pdo.php";


    // Lấy danh sách tin tức
    function get_new($lim){
        $sql = "SELECT  * FROM news ";
        if ($lim > 0){
            $sql .= "LIMIT ".$lim;
        }

        $sql .= " ORDER BY dateupload DESC";
    
        return pdo_query($sql);
        
    }


    // Lấy tin tức dựa vào id để đào sâu chi tiết tin tức
    function get_new_byid($id){
        $sql = "SELECT * FROM news where id = ? LIMIT 1";
        return pdo_query_one($sql, $id);
        
    }


?>