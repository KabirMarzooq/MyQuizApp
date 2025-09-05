<?php
  
  session_start();
    
   include("db.php");
   if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(isset($_POST["login"])){
 
     if(!empty($_POST["username"]) && !empty($_POST["pass"])){
 
         $name = mysqli_real_escape_string($conn,$_POST["username"]);
         $pass = mysqli_real_escape_string($conn,$_POST["pass"]);
 
         $result = mysqli_query($conn,"SELECT * FROM user WHERE username = '$name' AND pass_word = '$pass' ") or die("select error");
         $row = mysqli_fetch_assoc($result);
 
         if(is_array($row) && !empty($row)){
             $_SESSION['email'] = $row['email'];
             $_SESSION['username'] = $row['username'];
             $_SESSION['pass'] = $row['pass_word'];
             $_SESSION['phone'] = $row['phone'];
             $_SESSION['id'] = $row['id'];

             if(isset($_SESSION['pass'])){
                header("Location: quiz.php");

            }

         }else{
             echo "<script>alert('Wrong Username or password');</script>";
         }
 
        
 
     }
     
    }
 
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarly - Log In</title>
    <link rel="icon" type="image/jpg" href="../images/sch.jpg">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

    <style>
        body{
            background-image: url('../images/pik');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            font-family: Tahoma ;
            background-attachment: fixed;
            margin-left: 20px;
            margin-right: 20px;

            }

            .container{
                display: flex;
                justify-content: center;
                align-items: center;
                margin: auto;
                position: relative;
                top: 100px;
            }
            
            #box{
                border-bottom-right-radius: 30px ;
                background-color: rgba(204, 204, 204, 0.356);
                margin: auto;
                box-shadow: 1px 1px 4px white;
            }
            
            a button:hover{
                font-size: 1.7em;
            }

            .elessons{
                margin: 40px; 
                text-align: center; 
                text-shadow: 3px 3px 5px rgb(40, 40, 41); 
                font-size: xx-large; 
                font-family: Cooper Black;
            }

            .elessons b{
                color: white;
            }

    </style>

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-lg-12 col-sm-12" id="box" >
            <a href="logout.php"><button type="button" class="close">&times;</button></a>
                <div class="elessons">
                    <p>Scholarly</p>
                    <b>Log-In</b>
                </div>
            
                <form style="padding-top: 7%;" method="POST" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
                    <div class="row">
                        <div class="col-md-12 col-lg-12 col-sm-12">
                            <div class="form-group" style="padding: 10px; ">
                                <input type="text" required placeholder="Enter Username" name="username" class="form-control">
                            </div>
                        </div>
                        
                        <div class="col-md-12 col-lg-12 col-sm-12">
                            <div class="form-group" style="padding: 10px;">
                                <input type="password" placeholder="Enter Password" name="pass" required maxlength="9" minlength="9" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-12 col-sm-12">
                            <div class="form-group">
                                <input type="submit" value="LogIn" name="login" class="btn btn-block btn-dark">
                            </div>
                            Don't have an account? <a href="signup.php" style="text-decoration: underline; color:red; ">sign up now</a>
                        </div>
                    </div>
                   
                </form>

            </div>


        </div>


    </div>


    <script src="jquery.js"></script>
    <script src="../bootstrap/js/bootstrap.min.js"></script> 
</body>
</html>

<?php


   
?>