<?php
session_start();
error_reporting(0);
include ("./Admin/dbConnection.php");
error_reporting(0);
?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPMS ||  Booking History</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./CSS/main.css">
</head>

<body>
    <div class="container">
        <!-- Header Section Starts Here -->

        <?php include_once('C-header.php');?>

        <!-- Header Section Ends Here -->

        <!-- Booking History Body Section -->
        <section class="hero-section">
            <div class="pink-overlay"></div>
        </section>
        <div class="p-map">
            <h2>Booking History</h2>
            <div class="pathway">
                <div class="path"><a href="./appoinment.php">home</a><i class="fa-solid fa-greater-than"></i></div>
                <div class="path"><span>Booking History</span><i class="fa-solid fa-greater-than"></i></div>
            </div>
        </div>


        <!-- Booking History Information -->
        <section class="info serv-info">
            <span class="watermark serv-watermark">History</span>
            <h5>History</h5>
            <h2>Appointment Details</h2>
           
            
    <?php
  $userid= $_SESSION['bpmsuid'];
  $cid=$_GET['aptnumber'];
 $query=mysqli_query($connect,"select customers.ID as uid, customers.name,customers.email,customers.phoneNumber,appointment.ID as bid,appointment.aptNumber,appointment.aptDate,appointment.remarkDate,appointment.remark,appointment.aptTime,appointment.applyDate,appointment.status from appointment join customers on customers.ID=appointment.UserID where appointment.aptNumber='$cid'");
$cnt=1;
              while($row=mysqli_fetch_array($query))
              { ?>  
               <table class="table table-bordered">
                            <tr>
    <th>Appointment Number</th>
    <td><?php  echo $row['aptNumber'];?></td>
  </tr>
  <tr>
<th>Name</th>
    <td><?php  echo $row['name'];?></td>
  </tr>

<tr>
    <th>Email</th>
    <td><?php  echo $row['email'];?></td>
  </tr>
   <tr>
    <th>Mobile Number</th>
    <td><?php  echo $row['phoneNumber'];?></td>
  </tr>
   <tr>
    <th>Appointment Date</th>
    <td><?php  echo $row['aptDate'];?></td>
  </tr>
 
<tr>
    <th>Appointment Time</th>
    <td><?php  echo $row['aptTime'];?></td>
  </tr>
  
  
  <tr>
    <th>Apply Date</th>
    <td><?php  echo $row['applyDate'];?></td>
  </tr>
  

<tr>
    <th> Remark Status</th>
    <td> <?php $status=$row['status'];
if($status==''){
 echo "Waiting for confirmation";   
} else{
echo $status;
}
?> </td>
  </tr>
  <tr>
    <th>Remark Message</th>
    <td><?php $rmessage=$row['remark'];
if($rmessage==''){
 echo "Not update yet";   
} else{
echo $rmessage;
}
?></td>
  </tr>
  <tr>
    <th>Remark Date</th>
    <td><?php $rDate=$row['remarkDate'];
if($rDate==''){
 echo "Not update yet";   
} else{
echo $rDate;
}
?></td>
  </tr>
                        </table>
                        <?php } ?>
              
        </section>

        <!-- Services Body Section Ends Here -->


        <!-- Footer Starts -->
        <footer>
        <?php include_once('C-footer.php');?>
        </footer>

        <!-- Footer Ends Here -->
    </div>
</body>

</html>