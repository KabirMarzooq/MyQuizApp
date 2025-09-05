<?php
    include("header.php")
?>
<div style="padding-top: 150px;"></div>
<div class="container-fluid" >
    <div class="row">
        <div class="col-9 mx-auto">
            <form method="POST" action="">
                <div id="dict">
                        <header class="head">
                            <a href="quiz.php"><button type="button" id="lose" class="close">&times;</button></a>
                            <p id="p" class="p-2 text-center">Leaderboard</p>
                            <div class="col-md-12 col-lg-12 col-sm-12 mx-auto" id="auto">
                                <div class="col-lg-4" id="four">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-dark text-light border-dark">Category</span>
                                        </div>
                                        <select class="form-control" id="sel1">
                                            <option value = "Exam Practice">Exam Practice</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4" id="four">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend" >
                                            <span class="input-group-text bg-dark text-light border-dark">Subject</span>
                                        </div>
                                        <select class="form-control" id="sel1">
                                            <option value = "Aggregate">Aggregate</option>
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
                                    <a href="lead.php"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="black"><path d="M480-120q-75 0-140.5-28.5t-114-77q-48.5-48.5-77-114T120-480q0-75 28.5-140.5t77-114q48.5-48.5 114-77T480-840q82 0 155.5 35T760-706v-94h80v240H600v-80h110q-41-56-101-88t-129-32q-117 0-198.5 81.5T200-480q0 117 81.5 198.5T480-200q105 0 183.5-68T756-440h82q-15 137-117.5 228.5T480-120Zm112-192L440-464v-216h80v184l128 128-56 56Z"/></svg></a>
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