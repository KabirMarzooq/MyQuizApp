<?php
    session_start();

   include_once "db.php";

   if(isset($_POST["signup"])){

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        if(!empty($_POST['username']) && !empty($_POST['phone']) && !empty($_POST['pass']) && !empty($_POST['email'])){
    
            $name = $_POST['username'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $pass = $_POST['pass'];
          
    
            $sql = "INSERT INTO user (username,phone,email,pass_word) VALUES ('$name','$phone',' $email','$pass')";
    
            try{
                $execute = mysqli_query($conn, $sql);
                if( $execute){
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

                    header("Location: quiz.php");

                }
              
            }

        }

    }
            catch(mysqli_sql_exception){
                echo "<script>alert('The username/password/email/phone number is taken');</script>";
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
    <title>Scholarly - Sign Up</title>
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
        padding: 40px; 
        text-align: center; 
        text-shadow: 3px 3px 5px rgb(40, 40, 41); 
        font-size: xx-large; 
        font-family: Cooper Black;
    }

    </style>

</head>
<body>
    <div class="container ">
        <div class="row">
            <div class="col-md-12 col-lg-12 col-sm-12" id="box" >
                 <a href="logout.php"><button type="button" class="close">&times;</button></a>
                <div class="elessons">Scholarly</div>
                <form style="padding-top: 10%;" method="POST" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
                    <div class="row">
                        <div class="col-md-6 col-lg-6 col-sm-6"         >
                            <div class="form-group" style="padding: 10px; ">
                                <input type="text" required placeholder="Enter Username " name="username" class="form-control">
                            </div>
                            <div class="form-group" style="padding: 10px;">
                                <input type="tel" required maxlength="11" minlength="11" placeholder="Enter phone No." name="phone"  class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-sm-6">
                           <div class="form-group" style="padding: 10px;">
                                <input type="password" required maxlength="9" minlength="9" placeholder="Enter Password" name="pass"  class="form-control">
                            </div>
                            <div class="form-group" style="padding: 10px;">
                                <input type="email" required placeholder="Enter Email Address" name="email"  class="form-control">
                            </div>
                        </div>    
                     
                        <div class="col-md-12 col-lg-12 col-sm-12">
                            <div class="form-group">
                                <input type="submit" value="SignUp" name="signup" class="btn btn-block btn-dark">
                            </div>
                            Already have an account? <a href="login.php" style="text-decoration: underline; color:red; ">sign in</a>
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

