<?php
    if(isset($_POST["account"])){
        header("Location: subjects/account.php");

    }
    if(isset($_POST["agric"])){
        header("Location: subjects/agric.php");

    }
    if(isset($_POST["bio"])){
        header("Location: subjects/bio.php");

    }
    if(isset($_POST["chem"])){
        header("Location: subjects/chem.php");

    }
    if(isset($_POST["compt"])){
        header("Location: subjects/compt.php");

    }
    if(isset($_POST["econ"])){
        header("Location: subjects/econ.php");

    }
    if(isset($_POST["eng"])){
        header("Location: subjects/eng.php");

    }
    if(isset($_POST["geo"])){
        header("Location: subjects/geo.php");

    }
    if(isset($_POST["gov"])){
        header("Location: subjects/gov.php");

    }
    if(isset($_POST["lit"])){
        header("Location: subjects/lit.php");

    }
    if(isset($_POST["math"])){
        header("Location: subjects/math.php");

    }
    if(isset($_POST["phy"])){
        header("Location: subjects/phy.php");

    }

?>
<?php
    include("header.php")
?>
<div style="padding-top: 150px;"></div>
<div class="container-fluid">
    <div class="row">
        <div class="col-9 mx-auto">
            <form method="POST" action=" ">
                <div id="dict">
                    <a href="quiz.php"><button type="button" id="lose" class="close p-1">&times;</button></a>
                    <p>
                    Choose a Subject:
                    </p>
                        <button name="account" class="btn btn-block btn-outline-dark m-0 border border-bottom-0">Accounting</button>
                        <button name="agric" class="btn btn-block btn-secondary btn-outline-dark m-0 border border-bottom-0">Agricultural Science</button>
                        <button name="bio" class="btn btn-block btn-outline-dark m-0 border border-bottom-0">Biology</button>
                        <button name="chem" class="btn btn-block btn-secondary btn-outline-dark m-0 border border-bottom-0">Chemistry</button>
                        <button name="compt" class="btn btn-block btn-outline-dark m-0 border border-bottom-0">Computer</button>
                        <button name="econ" class="btn btn-block btn-secondary btn-outline-dark m-0 border border-bottom-0">Economics</button>
                        <button name="eng" class="btn btn-block btn-outline-dark m-0 border border-bottom-0">English Language</button>
                        <button name="geo" class="btn btn-block btn-secondary btn-outline-dark m-0 border border-bottom-0">Geography</button>
                        <button name="gov" class="btn btn-block btn-outline-dark m-0 border border-bottom-0">Government</button>
                        <button name="lit" class="btn btn-block btn-secondary btn-outline-dark m-0 border border-bottom-0">Literature</button>
                        <button name="math" class="btn btn-block btn-outline-dark m-0 border border-bottom-0">Mathematics</button>
                        <button name="phy" class="btn btn-block btn-secondary btn-outline-dark m-0 border border-bottom-0">Physics</button>        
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