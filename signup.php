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

    

        $fullName = $_POST['fullname'];
        $email = $_POST['email'];
        $phone = $_POST['phoneNumber'];
        $gender = $_POST['gender'];
        $password =( $_POST['password']);
        $ret=mysqli_query($connect, "select email from customers where email='$email' || phoneNumber='$phone'|| password='$password '");
        $result=mysqli_fetch_array($ret);

        
        
        if ($result>0) 
        {
            
            echo "<script>alert('Allready you have an account!.');</script>";
            echo "<script>window.location.href ='index.php'</script>";
            
        }
        else
        {
            $sql = "INSERT INTO customers(name,email,phoneNumber,gender,password) VALUES('$fullName','$email','$phone','$gender','$password')";
            $result = mysqli_query($connect,$sql);
                if ($result)
                {
                    echo "<script>alert(' successfully Added.');</script>";
                    echo "<script>window.location.href ='index.php'</script>";
                } else
                {
                    echo "<script>alert('Something Went Wrong. Please try again.');</script>";
                    echo "<script>window.location.href ='signup.php'</script>";
                }
        }
    }else{
        echo "<script>alert('Re-check password. Please try again.');</script>";
        echo "<script>window.location.href ='signup.php'</script>";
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
            <h2 ><a href="#booking-sec">Sign Up</a></h2>
            <div class="pathway">
                <div class="path"><a href="./index.php">home</a><i class="fa-solid fa-greater-than"></i></div>
                <div class="path"><span>Signup</span><i class="fa-solid fa-greater-than"></i></div>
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
            
              <h5>reservation</h5>
              <br>
            
                <h2>Register with us! </h2>
               
                <form id="booking-form" name="booking-form1" action="" method="POST">
                <input type="text" id="customer-name" name="fullname" pattern="[a-z . A-Z]{1,}" placeholder="Name" required>
                <br>
             
                    <input type="email" name="email" placeholder="EMAIL" id="user-email" required>
                    
                    <br>
                    <input type="tel" name="phoneNumber" id="user-num"pattern="[0-9]{10}" placeholder="PHONE" required>
                    <br>
                    <label for="gender">Gender</label>
                    <br>
                    <span>
                    <label for="male">Male</label>
                                <input type="radio" id="male" name="gender" value="male">
                               
                                <label for="female">Female</label>
                                <input type="radio" id="female" name="gender" value="female">
                              
                                <label for="other">Other</label>
                                <input type="radio" id="other" name="gender" value="other">
                                </span>
                                <br>
                    <input type="password"  name="password" placeholder="Password" required="true">
                    
                    <br>
                    <input type="password"  name="cpassword" placeholder="Repeat Password" required="true">
                    <br>  
                    
                 
                    <button type="submit" id="book-btn"name="submit">Signup</button>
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