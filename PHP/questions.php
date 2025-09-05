<?php
   include_once "db.php";

   if(isset($_POST["insert"])){

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        if(!empty($_POST['questions']) && !empty($_POST['opt_a']) && !empty($_POST['opt_b']) && !empty($_POST['opt_c']) && !empty($_POST['opt_d']) && !empty($_POST['correct']) && !empty($_POST['subject']) && !empty($_POST['topic'])){
    
            $que = $_POST['questions'];
            $A = $_POST['opt_a'];
            $B = $_POST['opt_b'];
            $C = $_POST['opt_c'];
            $D = $_POST['opt_d'];
            $right= $_POST['correct'];
            $subject = $_POST['subject'];
            $topic = $_POST['topic'];
          
    
            $sql = "INSERT INTO exam (questions,opt_a,opt_b,opt_c,opt_d,right_answer,subjects,topic) VALUES ('$que','$A','$B','$C','$D',' $right','$subject','$topic')";

            $execute = mysqli_query($conn, $sql);
    
           
        }
    }

 

  }




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elessons</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

    <style>
        body{
    background-image: url('images/pik');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height: 100vh;
    font-family: Tahoma ;
    background-attachment: fixed;
    margin: auto;

    }
    
    #box{
        width: 400px;
        height: 500px;
        border: 3px ;
        background-color: rgba(204, 204, 204, 0.356);
        margin: auto;
        overflow: auto;
        box-shadow: 1px 1px 4px white;
    }
    
    a:hover{
        font-size: 1.1em;
    }

    </style>

</head>
<body>
                <form style="padding-top: 10%;" method="POST" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
                    <div class="row">
                        <div class="col-md-6 col-lg-6 col-sm-6"         >
                            <div class="form-group" style="padding: 10px; ">
                                <input type="text" placeholder="question" name="questions" class="form-control">
                            </div>
                            <div class="form-group" style="padding: 10px;">
                                <input type="text"  placeholder="option a"  name="opt_a"  class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-sm-6">
                           <div class="form-group" style="padding: 10px;">
                                <input type="text"  placeholder="option b"  name="opt_b"  class="form-control">
                            </div>
                            <div class="form-group" style="padding: 10px;">
                                <input type="text"  placeholder="option c"  name="opt_c"  class="form-control">
                            </div>
                        </div>    
                        <div class="col-md-6 col-lg-6 col-sm-6">
                           <div class="form-group" style="padding: 10px;">
                                <input type="text"  placeholder="option d"  name="opt_d"  class="form-control">
                            </div>
                            <div class="form-group" style="padding: 10px;">
                                <input type="text"  placeholder="right answer"  name="correct"  class="form-control">
                            </div>
                        </div>    
                        <div class="col-md-6 col-lg-6 col-sm-6">
                           <div class="form-group" style="padding: 10px;">
                                <input type="text"  placeholder="subject"  name="subject"  class="form-control">
                            </div>
                            <div class="form-group" style="padding: 10px;">
                                <input type="text"  placeholder="topic"  name="topic"  class="form-control">
                            </div>
                        </div>    
                     
                        <div class="col-md-12 col-lg-12 col-sm-12">
                            <div class="form-group">
                                <input type="submit" value="Insert" name="insert" class="btn btn-block btn-dark">
                            </div>
                            Already have an account? <a href="login.php" style="text-decoration: underline; color:red; ">sign in</a>
                        </div>
                    </div>
                </form>

    <script src="jquery.js"></script>
    <script href="text/javascript" src="bootstrap/js/bootstrap.min.js"></script> 
</body>
</html>

