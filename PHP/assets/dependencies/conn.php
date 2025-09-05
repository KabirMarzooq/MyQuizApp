<?php 
    $localhost = "localhost";
    $user_conn = "root";
    $pass_conn = "";
    $db = "e-portal";
    $conn = mysqli_connect($localhost, $user_conn, $pass_conn, $db) or die();
    session_start();
?>