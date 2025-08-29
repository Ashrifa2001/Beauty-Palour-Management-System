<?php

session_start();
error_reporting(0);
include 'dbConnection.php';



?>



<!DOCTYPE html>
<!-- Designined by CodingLab | www.youtube.com/codinglabyt -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title> Dashboard| CodingLab </title>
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
 
	    <div class="home-content-1">
    
		<div class="overview-boxes">
					<div class="box">
					<?php $query1=mysqli_query($connect,"Select * from customers");
$totalcust=mysqli_num_rows($query1);
?>
					  <div class="right-side">
						<div class="box-topic">Total</div>
						<div class="box-topic1"> Customer</div>
						<div class="number"><?php echo $totalcust;?></div>
					  </div>
					</div>
				   
					<div class="box">
					<?php $query5=mysqli_query($connect,"Select * from  service");
$totalser=mysqli_num_rows($query5);
?>
					  <div class="right-side">
						<div class="box-topic">Total</div>
						<div class="box-topic1"> Services</div>
						<div class="number"> <?php echo $totalser;?> </div>
					  </div>
					</div>
					
					<div class="box">
					<?php $query2=mysqli_query($connect,"Select * from appointment");
$totalappointment=mysqli_num_rows($query2);
?>
					  <div class="right-side">
						<div class="box-topic">Total</div>
						<div class="box-topic1"> Appointment</div>
						<div class="number"> <?php echo $totalappointment;?> </div>
					  </div>
					</div>
			</div>
		</div>
	<div class="home-content-2">
		<div class="overview-boxes2">
				<div class="box2">
				<?php $query3=mysqli_query($connect,"Select * from appointment where Status='Selected'");
$totalaccapt=mysqli_num_rows($query3);
?>
				  <div class="right-side2">
					<div class="box-topic2">Total</div>
					<div class="box-topic21"> Accepted Appointment</div>
					<div class="number2"><?php echo $totalaccapt;?> </div>
				  </div>
				</div>

				<div class="box2">
				<?php $query4=mysqli_query($connect,"Select * from appointment where Status='Cancelled'");
$totalrejapt=mysqli_num_rows($query4);
?>
				  <div class="right-side2">
					<div class="box-topic2">Total</div>
					<div class="box-topic21">Rejected Appointment</div>
					<div class="number2"> <?php echo $totalrejapt;?></div>
				  </div>
				</div>

				<div class="box2">
				<?php
//todays sale
 $query6=mysqli_query($connect,"select invoice.serviceID as serviceID, service.Cost
 from invoice 
  join service  on service.serviceId=invoice.serviceID where date(postingDate)=CURDATE();");
while($row=mysqli_fetch_array($query6))
{
$todays_sale=$row['Cost'];
$todysale+=$todays_sale;

}
 ?>
				  <div class="right-side2">
					<div class="box-topic2">Today</div>
					<div class="box-topic21">Sales</div>
					<div class="number2"> <?php 
if($todysale==""):
							echo "0";
else:
	echo $todysale;
endif;?> </div>
				  </div>
				</div>
		</div>
	</div>
	<div class="home-content-3">
		<div class="overview-boxes3">
				<div class="box3">
				<?php
//Yesterday's sale
 $query7=mysqli_query($connect,"select invoice.serviceID as serviceID, service.Cost
 from invoice 
  join service  on service.serviceId=invoice.serviceID where date(postingDate)=CURDATE()-1;");
while($row7=mysqli_fetch_array($query7))
{
	$yesterdays_sale=$row7['Cost'];
	$yesterdaysale+=$yesterdays_sale;
	
}
 ?>
				  <div class="right-side3">
					<div class="box-topic3">Yesterday</div>
					<div class="box-topic31">Sales</div>
					<div class="number3"> <?php 
if($yesterdaysale==""):
							echo "0";
else:
	echo $yesterdaysale;
endif;
						?> </div>
				  </div>
				</div>

				<div class="box3">
				<?php
//Last Sevendays Sale
$query8=mysqli_query($connect,"select invoice.serviceID as serviceID, service.Cost
from invoice 
 join service  on service.serviceId=invoice.serviceID where date(postingDate)>=(DATE(NOW()) - INTERVAL 7 DAY);");
while($row8=mysqli_fetch_array($query8))
{
	$sevendays_sale=$row8['Cost'];
	$tseven+=$sevendays_sale;

}
 ?>
				  <div class="right-side3">
					<div class="box-topic3">Last sevenday</div>
					<div class="box-topic31">Sales</div>
					<div class="number3"> <?php 

if($tseven==""):
	echo "0";
else:
echo $tseven;
endif;?></div>
				  </div>
				</div>

				<div class="box3">
				<?php
//Total Sale
 $query9=mysqli_query($connect,"select invoice.serviceID as serviceID, service.Cost
 from invoice 
  join service  on service.serviceId=invoice.serviceID");
while($row9=mysqli_fetch_array($query9))
{
	$total_sale=$row9['Cost'];
	$totalsale+=$total_sale;

}
 ?>
				  <div class="right-side3">
					<div class="box-topic3">Total</div>
					<div class="box-topic31">Sales</div>
					<div class="number3"> <?php

if($totalsale==""):
					echo "0";
else:
echo $totalsale;
endif;
				?></div>
				  </div>
				</div>

		</div>
	</div>
	   
	
    <div class="homeAddcustomer">
     
	<?php include_once('dashfooter.php');?>
	
    </div>
    
   
    </section>
  <script src="script.js"></script>

</body>
</html>
