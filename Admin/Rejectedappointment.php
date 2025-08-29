<?php
include "./dbConnection.php";



?>


<!DOCTYPE html>
<!-- Designined by CodingLab | www.youtube.com/codinglabyt -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title> Drop Down Sidebar Menu | CodingLab </title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styleAddcustomer.css">
    <link rel="stylesheet" href="tablelist.css">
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
                    <h2>Cancelled Appointment</h2>
                </div>
                 
                        <div class="container">
                        
                        
                        <div class="row">
                            
                            <h4>Cancelled Appointment:</h4>
                            </br>
                            </br>
                        </div>
                        
                        <table class="table table-bordered">
                        
                        <thead>
                          <tr>
                              <th>ID</th>
                              <th>Appointment Number</th>
                              <th>Name</th>
                              <th>Mobile Number</th>
                              <th>Appointment Date</th>
                              <th>Appointment Time</th>
                              <th>Status</th>
                              <th>Action</th>
                              </tr>
                        </thead>

                        <tbody>
                        <?php
$ret=mysqli_query($connect,"select customers.name,customers.email,customers.phoneNumber,appointment.ID as bid,appointment.aptNumber,appointment.aptDate,appointment.aptTime,appointment.applyDate,appointment.status from appointment join customers on customers.ID=appointment.UserID where appointment.status='Cancelled'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>

						 <tr> <th scope="row"><?php echo $cnt;?></th> 
						 	<td><?php  echo $row['aptNumber'];?></td> 
						 	<td><?php  echo $row['name'];?></td>
						 	<td><?php  echo $row['phoneNumber'];?></td>
						 	<td><?php  echo $row['aptDate'];?></td> 
						 	<td><?php  echo $row['aptTime'];?></td>
						 	<?php if($row['status']==""){ ?>

                     <td class="font-w600"><?php echo "Not Updated Yet"; ?></td>
                     <?php } else { ?>
                      <td><?php  echo $row['status'];?></td><?php } ?> 
                    <td><a href="viewappointment.php?viewid=<?php echo $row['bid'];?>" class="btn btn-primary">View</a></td>
 </tr>   <?php 
$cnt=$cnt+1;
}?></tbody>  
                         
                        </table>
                       
                        </div>
        </div>
        <div class="homeAddcustomer">
            <?php include_once('dashfooter.php');?>
        </div>
    
    </section>
  <script src="script.js"></script>

</body>
</html>
