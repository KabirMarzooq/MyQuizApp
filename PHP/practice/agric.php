<?php
    include("header.php");
?> 
<header class="bg-light p-2">
    <img src="../../images/agric " height="50px" width="50px">
    <i>
        Agricultural Science
    </i>
    <a href="../exam.php"><button type="button" id="lose" class="close p-1 mr-3">&times;</button></a>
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
                    $query = mysqli_query($conn, "SELECT * FROM `topics` WHERE subject = 'Agriculture'");
                        while($fetch = mysqli_fetch_array($query)){

                        echo  "<a href='agric.php?id=".$fetch['web_id']."'> <button class='btn btn-light text-dark btn-block p-2 mb-1 border border-secondary shadow-lg text-left' id='' onclick='showmenu()'> ". $fetch['topic']."</button></a>";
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
                            $query = mysqli_query($conn, "SELECT * FROM `topics` WHERE subject = 'Agriculture'");
                                while($fetch = mysqli_fetch_array($query)){

                                echo  "<a href='agric.php?id=".$fetch['web_id']."'> <button class='btn btn-light text-dark btn-block p-2 mb-1 border border-secondary shadow-lg text-left' id='' onclick='showmenu()'> ". $fetch['topic']."</button></a>";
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
                        <h4 class="font-italic">Details</h4>
                        <div class="col-12">
                            <div class="row">
                                <div class="col-lg-5 w-75 h-50 bg-white p-3 m-2 shadow">
                                    <div class="input-group col input-group-sm d-flex" >
                                        <span> Number Of Questions</span>
                                        <div class="input-group-append mx-auto">
                                            <span class="bg-light rounded-circle p-2 shadow">10</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5 w-75 h-50 bg-white p-3 m-2 shadow">
                                    <div class="input-group col input-group-sm d-flex" >
                                        <span> Duration</span>
                                        <div class="input-group-append mx-auto">
                                            <span class="bg-light rounded-circle p-2 shadow">00:10:00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-5 w-75 h-50 bg-white p-3 m-2 shadow">
                                    <div class="input-group col input-group-sm d-flex" >
                                        <span> Obtainable Mark</span>
                                        <div class="input-group-append mx-auto">
                                            <span class="bg-light rounded-circle p-2 shadow">10</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5 w-75 h-50 bg-white p-3 m-2 shadow">
                                    <div class="input-group col input-group-sm d-flex" >
                                        <span>  Pass Mark</span>
                                        <div class="input-group-append mx-auto">
                                            <span class="bg-light rounded-circle p-2 shadow">80%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php 
                        if(isset($_GET['id'])){
                            $id = $_GET['id'];
                            $sel = mysqli_query($conn,"SELECT * FROM `topics` WHERE `web_id` = '$id'");
                            $ft = mysqli_fetch_array($sel);
                            $topic = $ft['topic'];
                            $subject = $ft['subject'];
                        }
                        ?>
                        <a href="!exam.php?topic=<?php echo $topic; ?>&subject=<?php echo $subject; ?>">
                            <button id="start" class="btn btn-dark rounded-circle p-3 mt-5 ml-2">Start</button>
                        </a>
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