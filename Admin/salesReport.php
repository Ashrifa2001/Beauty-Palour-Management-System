<?php
include 'dbConnection.php';


?>

<!DOCTYPE html>
<!-- Designined by CodingLab | www.youtube.com/codinglabyt -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title> Drop Down Sidebar Menu | CodingLab </title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styleAddcustomer.css">
    
   
    <!-- Boxiocns CDN Link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
   </head>
<body>
  <div class="sidebar close">
  <?php include_once('sidebar.php');?>
  </div>
  <section class="home-section">
        <?php include_once('dashead.php');?>
        <div class="homeAddform">
        
                <div class="Addheading">
                    <h2>Sales reports</h2>
                </div>
                
                        <div class="container">
                        <form method="post" name="bwdatesreport"  action="salesReportDetails.php" enctype="multipart/form-data">
                        <div class="row">
                            <h4>Sales reports :</h4>
                        </div>
                        <div class="row">
                            <label for="fromdate"><b>From Date</b></label>
                        </div>
                        <div class="row">
                            <input type="date" name="fromdate" id="fromdate" value="" required='true'>
                            
                        </div>
                        <br>
                        <div class="row">
                            <label for="todate"><b>To Date</b></label>
                        </div>
                        <div class="row">
                            <input type="date"  name="todate" id="todate" value=""  required='true'>
                            
                        </div>
                        <br>
                        
                        <div class="row">
                        <label for="RequestType"><b>Request Type</b></label>
                        </div>
                        
                        <label for="month">Month wise</label>
                        <input type="radio" name="requesttype" value="mtwise" checked="true">
                        <label for="year">Year wise</label>
                        <input type="radio" name="requesttype" value="yrwise">  
                                
                        
                        <br>
                        <div class="row">
                        <input type="submit" name="submit" class="button" value="Submit">
                        </div>
                        </form>
                        
                       

        
</div>
        </div>

        <div class="homeAddcustomer">
            <?php include_once('dashfooter.php');?>
        </div>
    
    </section>
  <script src="script.js"></script>
</body>
</html>
