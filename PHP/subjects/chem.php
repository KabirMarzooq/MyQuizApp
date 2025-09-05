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
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Introduction</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Nature Of Matter</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Separation Techniques</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Chemical Bonding</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Elements,Compounds And Mixtures</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Iupac names of Chemical Compounds</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Gas Laws</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Acids</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Bases</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Salts</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Electrolysis</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Chlorine And Other Halogens</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Oxygen</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Sodium</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Air and Flame</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Solubility and Solutions</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Radioactivity</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Water</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Carbohydrates</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Fats and Oils</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Proteins</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Organic Chemistry</li>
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