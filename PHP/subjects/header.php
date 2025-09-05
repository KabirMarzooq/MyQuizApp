<?php
     session_start();

     include("db.php");
 
     if(isset($_SESSION['id'])){
 
     }else{
         header("Location: ../elessons.php");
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
    <header class="what">
      <div class="container">
          <nav>
              <ul class="sidebar">
                  <li onclick=hideSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="black"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></a></li>
                  <li><a href="../quiz.php">Home</a></li>
                  <li><a href="../exam.php">Take an Exam</a></li>
                  <li><a href="../analysis.php">Performance Analysis</a></li>
                  <li><a href="../contact.php">Contact Us</a></li>
                  <li><a href="../inbox.php">Inbox</a></li>
                  <div style="padding-top: 15px;"></div>
                  <div style="padding-left: 30%;">
                      <a href="logout.php" style="font-family: Tahoma; ">    
                          <button class="btn btn-block"  style="cursor: pointer; background-color: black; color: white;"><small>Log Out</small></button>
                      </a>       
                  </div>
              </ul>

              <ul> 
                  <img src="../../images/sch.jpg" height="50px" width="50px">
                  <div class="std">Scholarly</div>
                  <li class="hideOnMobile"><a href="../quiz.php">Home</a></li>          
                  <li class="hideOnMobile"><a href="../analysis.php">Performance Analysis</a></li>
                  <li class="hideOnMobile"><a href="../inbox.php">Inbox</a></li>
                  <li class="hideOnMobile"><a href="../contact.php">Contact Us</a></li>
                <span class="hideOnMobile" style="padding-left: 8%;">    
                  <a href="logout.php" class="hideOnMobile" style="font-family: Tahoma; ">    
                      <button class="btn btn-block"  style="cursor: pointer; background-color: black; color: white;"><small>Log Out</small></button>
                  </a>  
                </span>
                  <li class="menu-button" onclick=showSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="black"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg></a></li>

              </ul>
          </nav>
      </div>
    </header>