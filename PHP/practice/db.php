<?php
$servername ="localhost";
$username ="root";
$password ="marzooQ123@";
$database = "signup";


   $conn= mysqli_connect($servername, $username, $password, $database);

   if(!$conn){

      die('There was an error');
   }
?>