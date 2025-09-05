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
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Drama Genre</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">African Drama</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Non-African Drama</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Prose Genre</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Wuthering Heights</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Invisible Man</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Poetry Genre</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Black Woman</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">The Leader and The Led</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Bat</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Binsey Poplars</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Raider Of The Treasure Trove</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Do Not Go Gentle Into That Good Night</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">The Good Morrow</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">The Caged Bird</li>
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