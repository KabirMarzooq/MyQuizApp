<?php
    include("header.php")
?>
<div style="padding-top: 150px;"></div>
<div class="container-fluid" >
    <div class="row">
        <div class="col-9 mx-auto">
            <form method="POST" action=" ">
                <div id="dict">
                        <header class="head">
                            <a href="quiz.php"><button type="button" id="lose" class="close p-1">&times;</button></a>
                            <p id="p" class="p-2 text-center">Exam History</p>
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