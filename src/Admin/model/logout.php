<?php
// Huy phien dang nhap de dang xuat
    session_start();
    session_destroy();
    header("location: ../index.php");
?>