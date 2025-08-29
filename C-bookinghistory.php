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
            <span class="watermark serv-watermark">Boking History</span>
            <h5>History</h5>
            <h2>Boking History</h2>
           
            <table border="2" >
            <thead>
        <tr>
            <th>NO</th>
            <th>Appointment Number</th>
            <th>Appointment Date</th>
            <th>Appointment Time</th>
            <th>Appointment Status</th>
            <th>Action</th>
            </tr>
    </thead>

    <tbody>
    <tr> 
    <?php
  $userid= $_SESSION['bpmsuid'];
 $query=mysqli_query($connect,"select customers.ID as uid, customers.name,customers.email,customers.phoneNumber,appointment.ID as bid,appointment.aptNumber,appointment.aptDate,appointment.aptTime,appointment.applyDate,appointment.status from appointment join customers on customers.ID=appointment.UserID where customers.ID='$userid'");
$cnt=1;
              while($row=mysqli_fetch_array($query))
              { ?>  
              
              <tr>
    <td><?php echo $cnt;?></td>
<td><?php echo $row['aptNumber'];?></td>
<td><p> <?php echo $row['aptDate']?> </p></td> 
<td><?php echo $row['aptTime']?></td> 
<td><?php $status=$row['status'];
if($status==''){
 echo "Waiting for confirmation";   
} else{
echo $status;
}
?>  </td>   

<td><button><a href="C-bookingview.php?aptnumber=<?php echo $row['aptNumber'];?>" class="btn btn-primary">View</a></button></td>       
</tr><?php $cnt=$cnt+1; } ?>
                             
    </tbody>
            </table>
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