<?php
    include("header.php")
?>
<div class="container" id="cont">
   <div class="row">
        <div class="col-md-12 col-lg-12 col-sm-12">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <p style=" font-family: Bahnschrift Condensed; color: white; font-size: xx-large; ">
                        Contact Us
                    </p>
                    <p style=" font-family: Agency FB; color: white; font-size: larger;">
                        We accept calls between 9am - 5pm, from Monday - Friday<br>
                        (Excluding Public Holidays)<br><br>
                        <b>Helplines ::</b><br>
                        +234 812 662 6571<br>
                        +234 904 546 3214<br>
                        +234 703 678 3295<br>
                        +234 913 456 9031<br>
                        +234 804 532 1094<br><br>
                        <b>Email address ::</b><br>
                        info@E-Lessons.ng<br><br>
                        <b>Website ::</b><br>
                        <a href="#" style="text-decoration: underline; color: darkred;">www.E-lessons.ng</a>                  
                    </p>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div id="act">
                        <form  method="POST" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
                            <div class="row">
                                <div class="col-md-12 col-lg-12 col-sm-12">
                                    <div class="form-group" style="padding: 10px; ">
                                        <input type="text" placeholder="Enter Username" name="username" class="form-control">
                                    </div>
                                </div>
                                
                                <div class="col-md-12 col-lg-12 col-sm-12">
                                    <div class="form-group" style="padding: 10px;">
                                        <input type="email" placeholder="Enter Email" name="pass"  class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-12 col-sm-12">
                                    <div class="form-group" style="padding: 10px;">
                                        <textarea placeholder="Comment :)" class="form-control"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-12 col-sm-12">
                                    <div class="form-group">
                                        <input type="submit" value="Send" name="send" class="btn btn-block btn-dark">
                                    </div>
                                </div>
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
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