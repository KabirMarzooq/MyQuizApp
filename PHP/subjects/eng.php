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
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Comprehension and Summary</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Reading Text</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Word Classes</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Phrases and Clauses</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Concord</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Question Tags</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Oral Forms</li>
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