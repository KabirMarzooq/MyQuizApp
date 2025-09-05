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
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Introduuction To Economics</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Basic Tools For Economic Analysis</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Economic Growth And Development</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Economic Systems</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Factors Of Production and Their Theories</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Financial Institution</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Industry and Industrialization</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Inflation</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Money</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">National Income</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Natural Resources and The Nigerian Economy</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Population</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Production</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Public Finance</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Theory Of Cost And Revenue</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Theory Of Demand</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Theory of Supply</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">International Trade</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Balance Of Payment</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Business Organizations</li>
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