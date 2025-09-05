<?php

    session_start();

    include("db.php");

    if(isset($_SESSION['id'])){

    }else{
        header("Location: elessons.php");
    }
  
  if(isset($_POST["study"])){

    header("Location: study.php");
  }

  if(isset($_POST["syllabus"])){

    header("Location: syllabus.php");
  }
  if(isset($_POST["history"])){

    header("Location: history.php");
  }
  if(isset($_POST["inbox"])){

    header("Location: inbox.php");
  }
  if(isset($_POST["search"])){

    header("Location: search.php");
  }
  if(isset($_POST["exam"])){

    header("Location: exam.php");
  }
  if(isset($_POST["book"])){

    header("Location: book.php");
  }
  if(isset($_POST["rank"])){

    header("Location: rank.php");
  }
  if(isset($_POST["contact"])){

    header("Location: contact.php");
  }
  if(isset($_POST["dictionary"])){

    header("Location: dictionary.php");
  }
  if(isset($_POST["leader"])){

    header("Location: lead.php");
  }
  if(isset($_POST["news"])){

    header("Location: news.php");
  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarly</title>
    <link rel="icon" type="image/jpg" href="../images/sch.jpg">
    <link rel="stylesheet" href="../css/quiz.css">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body>
    <header class="what">
      <div class="container">
          <nav>
              <ul class="sidebar">
                  <li onclick=hideSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="black"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></a></li>
                  <li><a href="quiz.php">Home</a></li>
                  <li><a href="exam.php">Take an Exam</a></li>
                  <li><a href="analysis.php">Performance Analysis</a></li>
                  <li><a href="contact.php">Contact Us</a></li>
                  <li><a href="inbox.php">Inbox</a></li>
                  <div style="padding-top: 15px;"></div>
                  <div style="padding-left: 30%;">
                      <a href="logout.php" style="font-family: Tahoma; ">    
                          <button class="btn btn-block"  style="cursor: pointer; background-color: black; color: white;"><small>Log Out</small></button>
                      </a>       
                  </div>
              </ul>

              <ul> 
                  <img src="../images/sch.jpg" height="50px" width="50px">
                  <div class="std">Scholarly</div>
                  <li class="hideOnMobile"><a href="quiz.php">Home</a></li>          
                  <li class="hideOnMobile"><a href="analysis.php">Performance Analysis</a></li>
                  <li class="hideOnMobile"><a href="inbox.php">Inbox</a></li>
                  <li class="hideOnMobile"><a href="contact.php">Contact Us</a></li>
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