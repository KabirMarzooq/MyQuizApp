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
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Meaning And Importance Of Agiculture</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Agricultural Laws And Reforms</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Land and Its Use</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Rock Formation</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Plant Nutrients And Nutrient Cycle</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Irrigation</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Drainage</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Simple Farm Tools</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Farm Machinery And Implements</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Agricultural Mechanization</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Farm Power</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Pasture and Forage Crops</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Forest Management</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Floriculture</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Disease of Crops</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Pest Of Crops</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Weeds</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Anatomy And Physiology Of Farm Animals</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Animal Reproduction</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Livestock Management</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Animal Nutrition</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Aquaculture</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Agricultural Insurance</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Agricultural Extension</li>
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