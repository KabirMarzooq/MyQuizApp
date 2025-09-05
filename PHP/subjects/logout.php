<?php
    session_start();
    include("db.php");

        $_SESSION['id'] = "";
        unset($_SESSION['id']);
        session_destroy();
        header("Location: ../elessons.php");
?>