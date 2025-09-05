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
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Number Bases</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Fraction</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Indices</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Logarithms</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Sets</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Surds</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Polynomials</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Variation</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Inequalities</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Progression</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Matrices and Determinants</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Angle and Lines</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Triangles And Polygons</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Mensuration Of Plane Shapes</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Circle Geometry</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Construction</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Loci</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Longitude and Latitudes</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Coordinate Geometry</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Trigonometry</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Differentiation</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Integration</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Statistics</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Permutation And Combination</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Probability</li>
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