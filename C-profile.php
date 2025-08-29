<?php
   session_start();
   error_reporting(0);
   include ("./Admin/dbConnection.php");
   error_reporting(0);
   
   $ID=$_SESSION['bpmsuid'];
    if(isset($_POST['submit']))
    {

        $fullName = $_POST['fullname'];
        $email = $_POST['email'];
        $phone = $_POST['phoneNumber'];
        $gender = $_POST['gender'];
      
        $sql = "UPDATE customers SET name='$fullName', email='$email',phoneNumber='$phone',gender='$gender' WHERE ID = $ID";
        $result = mysqli_query($connect,$sql);
        if ($result)
                {
                    echo "<script>alert(' Update successfully.');</script>";
                    echo "<script>window.location.href ='C-profile.php'</script>";
                } else
                {
                    echo "<script>alert('Something Went Wrong. Please try again.');</script>" .mysqli_error($connect);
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
            <h2 ><a href="#booking-sec">My profile</a></h2>
            <div class="pathway">
                <div class="path"><a href="./appoinment.php">home</a><i class="fa-solid fa-greater-than"></i></div>
                <div class="path"><span>profile</span><i class="fa-solid fa-greater-than"></i></div>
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
            <br> 
              <h5>reservation</h5>
              <br>
              <br> 
                <h2>User Profile! </h2>
                <?php
                            
                             $ret=mysqli_query($connect,"select * from  customers where ID='$ID'");
                             $cnt=1;
                            while ($row=mysqli_fetch_array($ret)) {
                                ?> 
                <form id="booking-form" name="booking-form1" action="" method="POST">
                <br> 
                <input type="text" id="customer-name" name="fullname" pattern="[a-z A-Z]{1,}"value="<?php echo $row['name'] ?>"  required>
                <br>
                <br> 
                    <input type="email" name="email" value="<?php echo $row['email'] ?>" id="user-email" required>
                    
                    <br> <br> 
                    <input type="tel" name="phoneNumber" id="user-num"pattern="[0-9]{10}" value="<?php echo $row['phoneNumber'] ?>" required>
                    <br> <br> 
                    <label for="gender">Gender</label>
                    <br>
                    <span>
                    <label for="male">Male</label>
                                <input type="radio" id="male" name="gender" value="male" <?php echo ($row["gender"] == 'Male') ? "checked" : ""; ?>>
                                <label for="female">Female</label>
                                
                                <input type="radio" id="female" name="gender"value="female" <?php echo ($row["gender"] == 'Female') ? "checked" : ""; ?>>
                                <label for="other">Other</label>
                                
                                <input type="radio" id="other" name="gender" value="other" <?php echo ($row["gender"] == 'Other') ? "checked" : ""; ?>>
                                
                               
                    
                                <?php } ?>
                            </span>
                            <br>  <br> 
                    <button type="submit" id="book-btn"name="submit">Reset Profile</button>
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