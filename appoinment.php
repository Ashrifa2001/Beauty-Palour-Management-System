<?php
session_start();
error_reporting(0);
include ("./Admin/dbConnection.php");
if (strlen($_SESSION['bpmsuid']==0)) {
  header('location:logout.php');
  } else{

      $query ="SELECT * FROM `service_time` ORDER BY `service_time`.`serviceTime` ASC";
      $result1=mysqli_query($connect , $query);
      $time="";
       while($row1 = mysqli_fetch_array($result1))
       {
          $time = $time."<option>$row1[1]</option>";
       }
  
     
if(isset($_POST['submit']))
  {
    $uid=$_SESSION['bpmsuid'];
    $adate=$_POST['aptDate'];
    $atime=$_POST['aptTime'];
    $aptnumber = mt_rand(100000000, 999999999);
    $query=mysqli_query($connect,"select ID from appointment where  aptDate='$adate' and aptTime='$atime' ");
    $ret=mysqli_num_rows($query);
    
    if($ret<1){
      $query2=mysqli_query($connect,"select ID from appointment where  aptDate='$adate' ");
      $ret2=mysqli_num_rows($query2);
         if($ret2<10){

         $query1=mysqli_query($connect,"insert into appointment(aptNumber,UserID,aptDate,aptTime) value('$aptnumber','$uid','$adate','$atime')");

        if ($query1) {
        $ret1=mysqli_query($connect,"select aptNumber from appointment where appointment.UserID='$uid' order by ID desc limit 1;");
        $result=mysqli_fetch_array($ret1);
         $_SESSION['aptno']=$result['aptNumber'];
        
         echo "<script>window.location.href='thankyou.php'</script>";  
          }
          else
            {
              echo '<script>alert("Something Went Wrong. Please try again")</script>';
            } 
        }
        else{
    
            echo "<script>alert('Appoinment Full in this Date. Book another day!');</script>";
            
          }
    }
    else
    {
      echo '<script>alert("All ready Booked Appoinment in this Time!\n Book another day!")</script>';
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
                <p> <br> </p>
                <div class="p-map1">
            <h2 ><a href="#booking-sec">Book Appointment</a></h2>
            <div class="pathway">
                <div class="path"><a href="./appoinment.php">home</a><i class="fa-solid fa-greater-than"></i></div>
                <div class="path"><span>Book Appointment</span><i class="fa-solid fa-greater-than"></i></div>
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
                   
                    
                   
                    <br>
                <h5>reservation</h5><br>
                    <br><br>
                   
                <h2>Book Appointment</h2>
                <br><br>  <br>
                <form id="booking-form" name="booking-form1" action="" method="POST">
                   
                <?php  $today = date('Y-m-d'); ?>
                 
                    <input type="date" name="aptDate" min="<?php echo $today; ?>"id="serv-date" required>
                    <br>
                    <br>
                    <br>
                    <br><br>
                    <select name="aptTime" id="aptTime" required>
                    <?php echo $time;?>
                    <br><br><br>
                    </select>
                    <br><br> <br><br>
                    <button type="submit" id="book-btn"name="submit">make an appointment</button>
                    <br><br><br>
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