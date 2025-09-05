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
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Classification</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Organization Of Life</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Forms In Which Living Cells Exist</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">The Cell and Its Environment</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Tissues And Supporting Systems</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Transport System</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Respiratory System</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Excretory System And Mechanism</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Homeostasis</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Nervous Co-ordination</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Sense Organs</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Reproduction</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Plant Nutrition</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Animal Nutrition</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Habitat</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Man And Health</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Conservation Of Natural Resources</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Variation</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Genetics</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Evolution</li>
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