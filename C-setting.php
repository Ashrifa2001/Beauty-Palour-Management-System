<?php
   session_start();
   error_reporting(0);
   include ("./Admin/dbConnection.php");
if (strlen($_SESSION['bpmsuid']==0)) 
    {
        header('location:logout.php');
    }
else
  {

    if(isset($_POST['submit']))
    {
        $userid=$_SESSION['bpmsuid'];
        $password =( $_POST['password']);
        $npassword =( $_POST['npassword']);
        $cpassword =( $_POST['cpassword']);


        $query1=mysqli_query($connect,"select ID from customers where ID='$userid' and password='$password'");
        $row=mysqli_fetch_array($query1);
        if($row>0)
        {
            if($npassword==$cpassword)
            {
                $ret=mysqli_query($connect,"update customers set password='$npassword' where ID='$userid'");

                echo '<script>alert("Your password successully changed.")</script>';
            }
            else
            {
                echo "<script>alert('Re-check your confirm password. Please try again.');</script>";
                echo "<script>window.location.href ='C-setting.php'</script>";
            }
        }
        else 
        {
            echo '<script>alert("Your current password is wrong.")</script>';
            
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPMS || Setting Page</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./CSS/main.css">
</head>

<body>
    <div class="container">
        <!-- Header Section Starts Here -->
        <?php include_once('C-header.php');?>
        

        <!-- Header Section Ends Here -->

        <!-- Home Body Section -->
        <div class="background">
            
        </div>

        <section id="hc-1" class="hero-sec">
            <div class="hero-details">
                <h5>beauty parlour</h5>
                <h1>get pretty look</h1>
                <p>We pride ourselves on our high quality work and attention to detail. The products we use are top quality branded products.</p>
                
                <div class="p-map1">
            <h2 ><a href="#booking-sec">Setting</a></h2>
            <div class="pathway">
                <div class="path"><a href="./appoinment.php">home</a><i class="fa-solid fa-greater-than"></i></div>
                <div class="path"><span>Change password</span><i class="fa-solid fa-greater-than"></i></div>
            </div>
            </div>

            
            
              </div>
            <div class="hero-banner">
                <img src="./images/bg_1.png" alt="image of a girl">
            </div>
        </section>
        <section id="booking-sec">
        <div class="booking-img-wrapper">
                <div class="booking-bg-img">
        
            <div class="booking-form-card">
            <br> <br>
              <h5>reservation</h5>
              <br>
              <br><br> 
                <h2>Change password!</h2>
                <br> <br>
                <form id="booking-form" name="booking-form1" action="" method="POST">
                    
                <input type="password"  name="password" placeholder="Current Password" required="true">
                    <br><br>
                    <input type="password"  name="npassword" placeholder="New Password" required="true">
                    
                    <br><br>
                    <input type="password"  name="cpassword" placeholder="Confirm Password" required="true">
                    <br>  <br> 
                   
                    <br>
                    <button type="submit" id="book-btn"name="submit">Save Changes</button>
                    <br>  <br>
                </form>
            </div>
            
            </div>
           
            </div>

        </section>


       

        <!-- Home Body Section Ends Here -->


        <!-- Footer Starts -->
        <footer>
        <?php include_once('C-footer.php');?>
        </footer>

        <!-- Footer Ends Here -->
    </div>


 
  <!--  <script>
function myFunction() 
{
  // Get the value of the input field with id="numb"
  let x = document.getElementById("username").value;
  // If x is Not a Number or less than one or greater than 10
  let text = "  ";
  if (isNaN(x)) 
    {
        text = "";
    } 
  else 
    {
        text = "Input not valid";
    }
  document.getElementById("demo").innerHTML = text;
}
</script>

-->








</body>

</html>