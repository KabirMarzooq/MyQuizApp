<?php
    include("header.php")
?>
      <div style="padding-top: 150px;"></div>
      <div class="container-fluid" >
        <div class="row">
            <div class="col-md-9 col-lg-9 col-sm-9 mx-auto">
                <form action="">
                    <div id="dict">
                        <header class="head col-12">
                            <a href="quiz.php"><button type="button" id="lose" class="close">&times;</button></a>
                            <p class="p"> Dictionary</p>
                            <div class="input-group col" id="input">
                                <input type="search" class="form-control" placeholder="Type a Word or Phrase">
                                <div class="input-group-append">
                                    <button class="btn btn-dark" type="submit">Search</button>
                                </div>
                            </div>
                        </header> 
                        <hr>
                        <section>
                        
                        </section>                  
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