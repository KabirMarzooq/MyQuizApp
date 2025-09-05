<?php
     session_start();

     include("db.php");
 
     if(isset($_SESSION['id'])){
 
     }else{
         header("Location: ../../index.php");
     }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarly</title>
    <link rel="icon" type="image/jpg" href="../../images/sch.jpg">
    <link rel="stylesheet" href="../../css/quiz.css">
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">

</head>
<body>
