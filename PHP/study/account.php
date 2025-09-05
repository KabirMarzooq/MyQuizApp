<?php
    include("header.php");
?> 
<header class="bg-light p-2">
    <img src="../../images/count.jpg " height="50px" width="50px">
    <i>
        Accounting
    </i>
    <a href="../study.php"><button type="button" id="lose" class="close p-1 mr-3">&times;</button></a>
</header>

<div style="padding-top: 50px;"></div>
<div class="container-fluid" >
    <div class="row">
        <div class="col-12">
            <div class="row m-1">
                <div class="col-lg-3 col-md-3 col-sm-0 bg-light rounded-lg" id="clas">
                    <p id="small" class="text-center">Topics</p>
                    <?php
                    $conn = mysqli_connect('localhost','root','marzooQ123@','signup');
                    $query = mysqli_query($conn, "SELECT * FROM `topics` WHERE subject = 'Accounting'");
                        while($fetch = mysqli_fetch_array($query)){

                        echo  "<a href='account.php?id=".$fetch['web_id']."'> <button class='btn btn-light text-dark btn-block p-2 mb-1 border border-secondary shadow-lg text-left' id='' onclick='showmenu()'> ". $fetch['topic']."</button></a>";
                            echo "";
                
                            
        }
                    ?>
                </div>
                <nav>
                    <ul class="bar">
                        <li onclick=hidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="black"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></a></li>
                        <p id="small" class="text-center">Topics</p>
                            <?php
                            $conn = mysqli_connect('localhost','root','marzooQ123@','signup');
                            $query = mysqli_query($conn, "SELECT * FROM `topics` WHERE subject = 'Accounting'");
                                while($fetch = mysqli_fetch_array($query)){

                                echo  "<a href='account.php?id=".$fetch['web_id']."'> <button class='btn btn-light text-dark btn-block p-2 mb-1 border border-secondary shadow-lg text-left' id='' onclick='showmenu()'> ". $fetch['topic']."</button></a>";
                                    echo "";
                        
                                    
                }
                            ?>
                    </ul>

                    <ul> 
                        <li class="menu" onclick=showbar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="white"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg></a></li>

                    </ul>
                </nav>
                <div class="col-lg-8 col-md-8 col-sm-12 bg-light rounded-lg ml-5 mx-auto" id="class">
                    <div id="div" class="p-3">
                        <?php
                            $conn = mysqli_connect('localhost','root','marzooQ123@','signup');
                            if(isset($_GET['id'])){
                                $subjectId = $_GET['id'];
                                $query = mysqli_query($conn, "SELECT * FROM `topics` WHERE `web_id` = '$subjectId'");
                                $fetch  = mysqli_fetch_assoc($query);
                                $subjectTopic = $fetch['topic'];
                                $query2 = mysqli_query($conn, "SELECT * FROM `exam` WHERE `topic` = '$subjectTopic'");
                                while($fetch2  = mysqli_fetch_assoc($query2)){
                        ?>
                        <h4 style="font-family: Bahnschrift Condensed; font-size: X-large;">Question</h4>
                        <span style="font-family: Bahnschrift Condensed; font-size: larger; padding-left: 15px;"><?php echo $fetch2['questions'];?></span><br><br>
                        <span style="font-family: Cooper Black;">A</span> <span style="font-family: Bell MT; font-size: large;"><?php echo $fetch2['opt_a'];?></span><br>
                        <span style="font-family: Cooper Black;">B</span> <span style="font-family: Bell MT; font-size: large;"><?php echo $fetch2['opt_b'];?></span><br>
                        <span style="font-family: Cooper Black;">C</span> <span style="font-family: Bell MT; font-size: large;"><?php echo $fetch2['opt_c'];?></span><br>
                        <span style="font-family: Cooper Black;">D</span> <span style="font-family: Bell MT; font-size: large;"><?php echo $fetch2['opt_d'];?></span><br><br>
                        <button class="btn btn-light text-dark border border-secondary shadow" >View Answer</button><br><br>
                        <?php 
                }
            }            
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <script src="../jquery.js"></script>
    <script src="../../bootstrap/js/bootstrap.min.js"></script>
    <script>
          <?php 
            if(isset($_GET['id'])){

          ?>

    const menu = document.querySelector('#div')
    menu.style.display = 'block';

          <?php       
            } 
        ?>

        function showbar(){
            const sidebar = document.querySelector('.bar')
            sidebar.style.display = 'flex'

        }
        function hidebar(){
            const sidebar = document.querySelector('.bar')
            sidebar.style.display = 'none' 
        }

    </script>
</body> 
</html>                