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
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Introduction To Geography</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Local Government</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">The Earth and Other Planets</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Movements Of the Earth</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Latitudes and Longitude</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">The Structure Of the Earth</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Rocks</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Mountain</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Plateau</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Environment</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Weather</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Climate</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Action Of Wind</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Glacial Actions</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Action Of Waves</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Volcanicity</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Transportation</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Nigeria Location and Position</li>
                        <li  class="list-group-item list-group-item-action text-dark list-group-item-light">Population Of Nigeria</li>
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