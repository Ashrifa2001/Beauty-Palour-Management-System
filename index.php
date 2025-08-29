<?php
session_start();
error_reporting(0);
include ("./Admin/dbConnection.php");
error_reporting(0);

if(isset($_POST['login']))
  {
    
    $email=$_POST['email'];
    $password=($_POST['password']);
    $query=mysqli_query($connect,"select ID from customers where  email='$email' && password='$password' ");
    $ret=mysqli_fetch_array($query);
    
    if($ret>0){
      $_SESSION['bpmsuid']=$ret['ID'];
     header('location:appoinment.php');
    }
    else{
    echo "<script>alert('Invalid Details.');</script>";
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
        <?php include_once('header.php');?>
        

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
            <h2 ><a href="#booking-sec">Get An Appointment</a></h2>
            <div class="pathway">
                <div class="path"><a href="./index.php">home</a><i class="fa-solid fa-greater-than"></i></div>
                <div class="path"><span>Login</span><i class="fa-solid fa-greater-than"></i></div>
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
              <br>
                <h2>Customer Login</h2>
                <br>  <br> 
                <form id="booking-form" name="booking-form1" action="" method="POST">
                    
                    <input type="email" name="email" placeholder="EMAIL" id="user-email" required>
                    <br>
                    <br> <br>
                    <input type="password"  name="password" placeholder="Password" required="true">
                    <br> 
                    <br> 
                    <br> <br>
                    <a class="link--gray" style="color: blue;" href="forgotpassword.php">Forgot Password?</a>
                    <br> <br> 
                    <a class="link--gray" style="color: blue;" href="signup.php">Sign Up?</a>
                    <br> 
                    <button type="submit" id="book-btn"name="login" class="btn btn-primary">Login</a></button>
                    <br><br> 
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