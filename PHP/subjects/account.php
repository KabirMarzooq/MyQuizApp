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
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Introduction to Accounting</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Account For Not Profit Making</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Correction Of Errors</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Depreciation Of Fixed Assets</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Principle Of Double Entry</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Stock Valuation</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Trial Balance</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Cash Book</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Introduction to Data Processing</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Public Sector Accounting</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Purchase Of Business</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">The Ledger</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Company Account</li>
                        <li class="list-group-item list-group-item-action text-dark list-group-item-light">Issue Of Shares</li>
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