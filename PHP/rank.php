<?php
    include("header.php")
?>
<div style="padding-top: 150px;"></div>
<div class="container-fluid" >
    <div class="row">
        <div class="col-lg-9 col-md-9 col-sm-12 mx-auto">
            <form method="POST" action=" ">
                <div id="dict">
                    <header class="head">
                        <a href="quiz.php"><button type="button" id="lose" class="close p-1">&times;</button></a>
                        <p id="p" class="p-2 text-center">Exam Ranking</p>
                        <a id = "a" class="d-flex justify-content-around text-body text-decoration-none">
                            <p>Weekly Ranking</p>
                            <p>Daily Ranking</p>       
                            <p>Challenge Ranking</p>
                        </a>
                    </header>                
                </div>
            </form>

        </div>
    </div>
</div>  

<script src="jquery.js"></script>
<script src="../bootstrap/js/bootstrap.min.js"></script> 

    <script>
        function showSidebar(){
            const sidebar = document.querySelector('.sidebar')
            sidebar.style.display = 'flex'

        }
        function hideSidebar(){
            const sidebar = document.querySelector('.sidebar')
            sidebar.style.display = 'none' 
        }
    </script>
</body>    
</html>