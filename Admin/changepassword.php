<?php
include 'dbConnection.php';

if(isset($_POST['submit']))
{
   
    $password =( $_POST['currentpassword']);
    $npassword =( $_POST['newpassword']);
    $cpassword =( $_POST['confirmpassword']);


    $query1=mysqli_query($connect,"select ID from admin_details where password='$password'");
    $row=mysqli_fetch_array($query1);
    if($row>0)
    {
        if($npassword==$cpassword)
        {
            $ret=mysqli_query($connect,"update admin_details set password='$npassword' where password='$password'");

            echo '<script>alert("Your password successully changed.")</script>';
        }
        else
        {
            echo "<script>alert('Re-check your confirm password. Please try again.');</script>";
            echo "<script>window.location.href ='changepassword.php'</script>";
        }
    }
    else 
    {
        echo '<script>alert("Your current password is wrong.")</script>';
        
    }
}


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
                    <h2>Change Password</h2>
                </div>
                
                        <div class="container">
                        <form action=""method="post" name="changepassword">
                        
                        <div class="row">
                            
                            <h4>Reset your Password :</h4>
                            
                        </div>
                        
     
                        <div class="row">
                            <div class="col-25">
                            <label for="fname">Current Password</label>
                            </div>
                            <div class="col-75">
                            <input type="password" name="currentpassword" value="" id="currentpassword" required="true">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-25">
                            <label for="fname">New Password</label>
                            </div>
                            <div class="col-75">
                            <input type="password" id="newpassword" value="" name="newpassword" required="true">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-25">
                            <label for="fname">Confirm Password</label>
                            </div>
                            <div class="col-75">
                            <input type="password" id="confirmpassword" value="" name="confirmpassword" required="true">
                            </div>
                        </div>
                        
                        <br>
                        <div class="row">
                        <input type="submit" name="submit"class="button" value="Save changes">
                           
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
