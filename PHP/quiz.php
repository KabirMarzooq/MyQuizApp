<?php
    include("header.php")
?>
  <div style="padding-top: 150px;"></div>
    <div class="container" >
        <div class="row">
            <div class="col-md-12 col-lg-12 col-sm-12">
                <form method="POST" action="quiz.php">
                    <div id ="type">
                        <div>
                            <p id ="writer"><?php echo "WELCOME ".ucwords (stristr($_SESSION['username'], " "))." !";?></p>
                        </div>
                    </div>
                    <div class="row" id="box3">
                        <div class="col-md-12 col-lg-6 col-sm-12 order-lg-3" style="height: 300px; margin-bottom: 20px;" >
                            <div id="demo"  class="carousel slide carousel-fade" data-ride="carousel" data-pause="false">
            
                                <ul class="carousel-indicators">
                                    <li data-target="#demo" data-slide="0"></li>
                                    <li data-target="#demo" data-slide="1"></li>
                                    <li data-target="#demo" data-slide="2"></li>
                                    <li data-target="#demo" data-slide="3"></li>
                                    <li data-target="#demo" data-slide="4"></li>
                                    <li data-target="#demo" data-slide="5"></li>
                                    <li data-target="#demo" data-slide="6"></li>
                                    <li data-target="#demo" data-slide="7"></li>
                                    <li data-target="#demo" data-slide="8"></li>
                                    <li data-target="#demo" data-slide="9"></li>
                                </ul>
                                   <div class="carousel-inner">
                        
                                    <div class="carousel-item active"><div><img src="../images/people" width="100%" height="300px" ></div></div> 
                                    <div class="carousel-item "><div><img src="../images/edu.jpg" width="100%" height="300px"></div></div>
                                    <div class="carousel-item "><div><img src="../images/chem" width="100%" height="300px"></div></div>  
                                    <div class="carousel-item "><div><img src="../images/yellow" width="100%" height="300px"></div></div> 
                                    <div class="carousel-item "><div><img src="../images/world" width="100%" height="300px"></div></div>  
                                    <div class="carousel-item "><div><img src="../images/teacher" width="100%" height="300px"></div></div>  
                                    <div class="carousel-item "><div><img src="../images/image" width="100%" height="300px"></div></div>
                                    <div class="carousel-item "><div><img src="../images/lined" width="100%" height="300px"></div></div>
                                    <div class="carousel-item "><div><img src="../images/hat" width="100%" height="300px"></div></div>  
                                    <div class="carousel-item "><div><img src="../images/vector" width="100%" height="300px"></div></div>  
                       
                        
                                    <a class="carousel-control-prev" href="#demo" data-slide="prev">
                        
                                        <span class="carousel-control-prev-icon"></span>
                        
                                    </a>
                                    <a class="carousel-control-next" href="#demo" data-slide="next">
                        
                                        <span class="carousel-control-next-icon"></span>
                                        
                                    </a>
                                   </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-sm-6 order-lg-1"  style="height: 300px; margin: auto;" >
                            <button name="study" id="box" class="btn btn-block">Study Past Question</button>
                            <button name="leader" id="box" class="btn btn-block">Leaderboard</button>
                            <button name="history" id="box" class="btn btn-block">Exam History</button>
                            <button name="syllabus" id="box" class="btn btn-block">Syllabus</button>
                            <button name="search" id="box" class="btn btn-block">Question Search</button>
                            <button name="inbox" id="box" class="btn btn-block">Check InBox</button>
                            
            
                        </div>
                        <div class="col-md-6 col-lg-3 col-sm-6 order-lg-2"  style="height: 300px; margin: auto;">
                            <button name="exam" id="box" class="btn btn-block">Practice Past Question</button>
                            <button name="book" id="box" class="btn btn-block">My Bookmarks</button>
                            <button name="rank" id="box" class="btn btn-block">Exam Ranking</button>
                            <button name="news" id="box" class="btn btn-block">News</button>
                            <button name="dictionary" id="box" class="btn btn-block">Dictionary</button>
                            <button name="contact" id="box" class="btn btn-block">Contact Us</button>
                         
            
                        </div>
                    </div>
            

                
                </form>

            </div>
        </div>
    </div>  
    
    <div style="padding-top: 2cm;">
        <?php
            include("footer.php");
        ?>
