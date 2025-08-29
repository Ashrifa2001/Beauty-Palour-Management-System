<?php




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
                    <h2>Update Services</h2>
                </div>
                
                        <div class="container">
                        <form action="/action_page.php">
                        
                        <div class="row">
                            
                            <h4> Update Parlour Services :</h4>
                            
                        </div>
                           
                           
                        <div class="row">
                            <div class="col-25">
                            <label for="fname">Service Name</label>
                            </div>
                            <div class="col-75">
                            <input type="text" id="service-name" name="service-name" placeholder="Service Name" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-25">
                            <label for="text">Cost</label>
                            </div>
                            <div class="col-75">
                            <input type="number" id="cost" name="cost" placeholder="Cost" min="0" required>
                            
                            </div>
                        </div>
                        
                        <br>
                        <div class="row">
                            <input type="submit" value="Update">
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
