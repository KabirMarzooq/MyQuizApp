<?php
   if(isset($_POST["eng"])){
    header("Location: study/english.php") ;
   }

   if(isset($_POST["acc"])){
    header("Location: study/account.php") ;
   }

   if(isset($_POST["agric"])){
    header("Location: study/agric.php") ;
   }

   if(isset($_POST["bio"])){
    header("Location: study/bio.php") ;
   }

   if(isset($_POST["chem"])){
    header("Location: study/chem.php") ;
   }

   if(isset($_POST["compt"])){
    header("Location: study/computer.php") ;
   }

   if(isset($_POST["econ"])){
    header("Location: study/econ.php") ;
   }

   if(isset($_POST["geo"])){
    header("Location: study/geo.php") ;
   }

   if(isset($_POST["gov"])){
    header("Location: study/gov.php") ;
   }

   if(isset($_POST["lit"])){
    header("Location: study/lite.php") ;
   }

   if(isset($_POST["math"])){
    header("Location: study/math.php") ;
   }

   if(isset($_POST["phy"])){
    header("Location: study/phy.php") ;
   }

?>
<?php
    include("header.php")
?>
<div style="padding-top: 150px;"></div>
<div class="container-fluid" >
    <div class="row">
        <div class="col-9 mx-auto">
            <form method="POST" action="study.php">
                <div id="box2">
                    <div class="col-12">
                        <div class="row justify-content-around p-2">
                            <button class="col-lg-4 col-md-4  btn btn-light border border-light rounded-lg p-3" name="eng">
                                <img id="src" src="../images/booke">
                                <p>English Language</p>
                            </button>
                            <button class="col-lg-3 col-md-3  btn btn-light border border-light rounded-lg p-3" name="acc">
                                <img id="src" src="../images/count.jpg">
                                <p>Accounting</p>
                            </button>
                            <button class="col-lg-4 col-md-4  btn btn-light border border-light rounded-lg p-3" name="agric">
                                <img id="src" src="../images/agric">
                                <p>Agricultural Science</p>
                            </button>
                        </div>
                        <div class="row justify-content-around p-2">
                            <button class="col-lg-4 col-md-4  btn btn-light border border-light rounded-lg p-3" name="bio">
                                <img id="src" src="../images/biology">
                                <p>Biology</p>
                            </button>
                            <button class="col-lg-3 col-md-3  btn btn-light border border-light rounded-lg p-3" name="chem">
                                <img id="src" src="../images/chemistry">
                                <p>Chemistry</p>
                            </button>
                            <button class="col-lg-4 col-md-4  btn btn-light border border-light rounded-lg p-3" name="compt">
                                <img id="src" src="../images/computer">
                                <p>Computer Science</p>
                            </button>
                        </div>
                        <div class="row justify-content-around p-2">
                            <button class="col-lg-4 col-md-4  btn btn-light border border-light rounded-lg p-3" name="econ">
                                <img id="src" src="../images/economics">
                                <p>Economics</p>
                            </button>
                            <button class="col-lg-3 col-md-3  btn btn-light border border-light rounded-lg p-3" name="geo">
                                <img id="src" src="../images/geography">
                                <p>Geography</p>
                            </button>
                            <button class="col-lg-4 col-md-4  btn btn-light border border-light rounded-lg p-3" name="gov">
                                <img id="src" src="../images/rome">
                                <p>Government</p>
                            </button>
                        </div>
                        <div class="row justify-content-around p-2">
                            <button class="col-lg-4 col-md-4  btn btn-light border border-light rounded-lg p-3" name="lit">
                                <img id="src" src="../images/feather">
                                <p>Literature</p>
                            </button>
                            <button class="col-lg-3 col-md-3  btn btn-light border border-light rounded-lg p-3" name="math">
                                <img id="src" src="../images/math">
                                <p>Mathematics</p>
                            </button>
                            <button class="col-lg-4 col-md-4 btn btn-light border border-light rounded-lg p-3" name="phy">
                                <img id="src" src="../images/physics">
                                <p>Physics</p>
                            </button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>  

    <script src="jquery.js"></script>
    <script src="../bootstrap/js/bootstrap.min.js"></script> 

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