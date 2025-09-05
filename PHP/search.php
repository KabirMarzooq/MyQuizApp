<?php
    include("header.php")
?>
<div style="padding-top: 150px;"></div>
<div class="container-fluid" >
    <div class="row">
        <div class="col-md-9 col-lg-9 col-sm-9 mx-auto">
            <form method="POST" action="">
                <div id="dict">
                        <header class="head col-12">
                            <a href="quiz.php"><button type="button" id="lose" class="close">&times;</button></a>
                            <p class="p">Question Search</p>
                            <div class="col-md-12 col-lg-12 col-sm-12 mx-auto" id="auto">
                                <div class="col-lg-4" id="four">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-dark text-light border-dark">Subject</span>
                                        </div>
                                        <select class="form-control" id="sel1">
                                            <option value = "English Language">English Language</option>
                                            <option value = "Accounting">Accounting</option>
                                            <option value = "Agricultural Science">Agricultural Science</option>
                                            <option value = "Biology">Biology</option>
                                            <option value = "Chemistry">Chemistry</option>
                                            <option value = "Computer Science">Computer Science</option>
                                            <option value = "Economics">Economics</option>
                                            <option value = "Geography">Geography</option>
                                            <option value = "Government">Government</option>
                                            <option value = "Literature">Literature</option>
                                            <option value = "Mathematics">Mathematics</option>
                                            <option value = "Physics">Physics</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4" id="four">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend" >
                                            <span class="input-group-text bg-dark text-light border-dark">Source</span>
                                        </div>
                                        <select class="form-control" id="sel1">
                                            <option value = "Search Everywhere">Search Everywhere</option>
                                            <option value = "Search Question">Search Question</option>
                                            <option value = "Search Explanation">Search Explanation</option>
                                            <option value = "Search Topic">Search Topic</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4" id="four">
                                    <div class="input-group col input-group-sm" >
                                        <input type="search" class="form-control" id="aid">
                                        <div class="input-group-append">
                                            <button class="btn btn-secondary" type="submit" id="aide">Search</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </header>                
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