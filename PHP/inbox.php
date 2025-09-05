<?php
    include("header.php")
?>
      <div style="padding-top: 200px;"></div>
       <div class="container">
           <div class="row">
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class="form-group">
                        <label for="sel1" id="p">
                            Inbox Messages
                        </label><br>
                        <select class="form-control" id="sel1">
                            <option value="All Messages">All Messages</option>
                            <option value="Read">Read</option>
                            <option value="Unread">Unread</option>
                        </select>
                    </div>
                </div>
           </div>
        </div>
    <div style="padding-top: 5cm;">
    <div style="padding-top: 1cm;">
        <?php
            include("footer.php");
        ?>