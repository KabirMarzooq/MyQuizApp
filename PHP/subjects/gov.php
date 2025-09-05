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
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Basic Concepts Of Government</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Arms Of Government</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Citizenship</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Constitution</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Foreign Policy</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Forms Of Government</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">International Organizations</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Military Rule In Nigeria</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Political Parties And Systems</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Pre-Colonial Political Systems</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Process Of Decolonization</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Processes Of Legislation</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Structure Of Governance</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Structure Of Nigerian Federalism</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">The Civil Service</li>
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