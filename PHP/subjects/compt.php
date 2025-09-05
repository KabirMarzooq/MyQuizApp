<?php
    include("header.php")
?>
<div style="padding-top: 150px;"></div>
<div class="container-fluid" >
    <div class="row">
        <div class="col-9 mx-auto">
            <form method="POST" action="">
                <div id="dict">
                    <p> 
                        <a href="../syllabus.php"><button type="button" id="lose" class="close p-1">&times;</button></a>
                    </p>
                    <ul class="list-group">
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Computing Devices I</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Computing Devices II</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Computer Ethics</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Computer Hardware</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Logic Gates</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Computer Software</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Word Processing</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Spreadsheet</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Graphics</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Managing Computer Files</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Booting</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">ICT</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Networking</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Programming Language</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">High-Level Language</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Algorithm and Flowchart</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">BASIC Programming</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">System Development Cycle</li>
                    </ul>     
                </div>
            </form>

        </div>
    </div>
</div>  
    <script src="../jquery.js"></script>
    <script src="../../bootstrap/js/bootstrap.min.js"></script> 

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