<?php
    include("header.php")
?>
    <div style="padding-top: 100px;">
                <!-- partial -->
                <div class="main-panel ">
                <div class="content-wrapper m-5" id="body">
                    <div class="row" id="chart">
                    <div class="col-lg-9 grid-margin stretch-card" >
                                <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Your Performance</h4>
                                    <canvas id="areaChart" style="height:150px"></canvas>
                                </div>
                                </div>
                            </div>
                    </div>
                </div>
                <!-- content-wrapper ends -->
                    <?php 
                    include_once "assets/dependencies/footer.php";
                    ?>
                </div>
    
    <div style="padding-top: 1cm;">
        <?php
            include("footer.php");
        ?>