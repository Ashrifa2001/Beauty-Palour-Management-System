<?php
session_start();
error_reporting(0);
include ("./Admin/dbConnection.php");
error_reporting(0);
if(isset($_POST['submit']))
  {
    $password =( $_POST['password']);
    $cpassword =( $_POST['cpassword']);
    if($password==$cpassword){ 

    $contactno=$_POST['phoneNumber'];
    $email=$_POST['email'];
$password=$_POST['password'];
        $query=mysqli_query($connect,"select ID from customers where  email='$email' and phoneNumber='$contactno' ");
        
    $ret=mysqli_num_rows($query);
    if($ret>0){
        $_SESSION['phoneNumber']=$contactno;
        $_SESSION['email']=$email;
      $query1=mysqli_query($connect,"update customers set password='$password'  where  email='$email' && phoneNumber='$contactno' ");
       if($query1)
   {
echo "<script>alert('Password successfully changed');</script>";
echo "<script>window.location.href ='index.php'</script>";
   }
     
    }
    else{
    
      echo "<script>alert('Invalid Details. Please try again.');</script>";
      
    }
  
}else
{
    echo "<script>alert('Re-check password. Please try again.');</script>";
    
}
  }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPMS || Home Page</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./CSS/main.css">
</head>

<body>
    <div class="container">
        <!-- Header Section Starts Here -->
        <br>     <br>     <br>
        <?php include_once('header.php');?>
        <br>

        

        <!-- Header Section Ends Here -->

        <!-- Home Body Section -->
        <div class="background">
            
        </div>

        

        <section id="booking-sec">
        <div class="booking-img-wrapper">
                <div class="booking-bg-img">
        
            <div class="booking-form-card">
            <br> <br> 
              <h5>reservation</h5>
              <br>
              <br>
                <h2>Reset your password</h2>
                <br> 
                <form id="booking-form" name="booking-form1" action="" method="POST">
                    
                    <input type="email" name="email" placeholder="EMAIL" id="user-email" required>
                    
                    <br>
                    <input type="tel" name="phoneNumber" id="user-num"pattern="[0-9]{10}" placeholder="PHONE" required>
                    <br>
                    <input type="password"  name="password" placeholder="New Password" required="true">
                    
                    <br>
                    <input type="password"  name="cpassword" placeholder="Confirm Password" required="true">
                    <br>  <br> 
                    <a class="link--gray" style="color: blue;" href="index.php">Sign In?</a>
                    <br>
                    <button type="submit" id="book-btn"name="submit">Submit</button>
                    <br>  
                </form>
            </div>
            
            </div>
           
            </div>

        </section>

        <!-- Home Body Section Ends Here -->


        <!-- Footer Starts -->
        <footer>
        <?php include_once('footer.php');?>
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