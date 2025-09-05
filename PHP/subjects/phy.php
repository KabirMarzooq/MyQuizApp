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
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Motion</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Equilibrum Of Forces</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Energy</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Solids And Fluids</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Simple Harmonic Motion</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Astrophysics</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Temperature And Heat</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Heat Energy</li>  
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Waves</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Sound Waves</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Light</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Lenses</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Description Of Fields</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Gravitational Field</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Electric Field</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Current Electricity </li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Magnetic Fields</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">ElectroMagnetic Fields </li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Simple A.C Circuits</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Structure Of The Atoms</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light"> Structure Of The Nucleus </li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Wave Particle Paradox</li>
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