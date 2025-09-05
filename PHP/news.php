<?php
    include("header.php")
?>
      <div style="padding-top: 150px;"></div>
      <div class="container-fluid" >
        <div class="row">
            <div class="col-9 mx-auto">
                <form method="POST" action="">
                    <div id="dict">
                         <header class="head col-12">
                            <a href="quiz.php"><button type="button" id="lose" class="close p-1">&times;</button></a>
                            <p id="p" class="p-2 text-center">News</p>
                            <div class="col-6 mx-auto p-2">
                                <button type="button" class="btn btn-block btn-outline-light text-dark">Select School</button> 
                            </div>                            
                         </header>   
                         <div class="col-8 mx-auto align-content-center p-5">
                            <div class="form-group">
                                <label for="sel1" id="p" class="text-dark text-nowrap">
                                    Your School news
                                </label><br>
                                <select class="form-control bg-light border border-secondary rounded-lg shadow-lg ml-4" id="sel1">
                                    <option value = "All">All</option>
                                    <option value = "A.D Rufa'i College Of Legal Islamic Studies">A.D Rufa'i College Of Legal Islamic Studies</option>
                                    <option value = "Abia State College of Education">Abia State College of Education</option>
                                    <option value = "Abia State College of Health Sciences and Management Technology">Abia State College of Health Sciences and Management Technology</option>
                                    <option value = "Abia State University">Abia State University</option>
                                    <option value = "Abia State Polytechnic">Abia State Polytechnic</option>
                                    <option value = "Abubakar Tafawa Balewa University">Abubakar Tafawa Balewa University</option>
                                    <option value = "Achievers University">Achievers University</option>
                                    <option value = "Adamawa State University">Adamawa State University</option>
                                    <option value = "Adamawa State Polytechnic">Adamawa State Polytechnic</option>
                                    <option value = "Al-Hikmah University">Al-Hikmah University</option>
                                    <option value = "Babcock University">Babcock University</option>
                                    <option value = "Bayero University Kano">Bayero University Kano</option>
                                    <option value = "Bowen University">Bowen University</option>
                                    <option value = "Clifford University">Clifford University</option>
                                    <option value = "College Of Education, Zuba">College Of Health and Technology, Ile-ife</option>
                                    <option value = "Covenant University">Covenant University</option>
                                    <option value = "Delta State College Of Agriculture">Delta State College Of Agriculture</option>
                                    <option value = "Delta State Polytechnic, Ozoro">Delta State Polytechnic, Ozoro</option>
                                    <option value = "Dominican University, Ibadan">Dominican University, Ibadan</option>
                                    <option value = "Ebonyi State University">Ebonyi State University</option>
                                    <option value = "Elizade University">Elizade University</option>
                                    <option value = "Emirates College of Health Science and Technology">Emirates College of Health Science and Technology</option>
                                    <option value = "FCT College Of Education, Zuba">FCT College Of Education, Zuba</option>
                                    <option value = "Federal College Of Agriculture, Akure">Federal College Of Agriculture, Akure</option>
                                    <option value = "Federal College Of Fisheries And Marine Technology">Federal College Of Fisheries And Marine Technology</option>
                                    <option value = "Federal Training Centre Lagos">Federal Training Centre Lagos</option>
                                    <option value = "Federal University Of Technology Minna">Federal University Of Technology Minna</option>
                                    <option value = "Flying Dove Institute Of Imformation And Techology, Abujas">Flying Dove Institute Of Imformation And Techology, Abuja</option>
                                    <option value = "Greenfield University, Kaduna">Greenfield University, Kaduna</option>
                                    <option value = "Gregory University, Uturu">Gregory University, Uturu</option>
                                    <option value = "Hallmark University">Hallmark University</option>
                                    <option value = "Igbineidon University">Igbineidon University</option>
                                    <option value = "Interlink Polytechnic">Interlink Polytechnic</option>
                                    <option value = "Kinsey College Of Education, Illorin">Kinsey College Of Education, Illorin</option>
                                    <option value = "Landmark University">Landmark University</option>
                                    <option value = "Madonna University">Madonna University</option>
                                    <option value = "Metropolitan Institute Of Technology">Metropolitan Institute Of Technology</option>
                                    <option value = "NIIT">NIIT</option>
                                    <option value = "National Film Institute">National Film Institute</option>
                                    <option value = "Nigeria Defence Academy">Nigeria Defence Academy</option>
                                    <option value = "Philomath University">Philomath University</option>
                                    <option value = "Southwestern University">Southwestern University</option>
                                    <option value = "University of Mkar">University of Mkar</option>
                                    <option value = "Veritas University, Abuja">Veritas University, Abuja</option>
                                </select>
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