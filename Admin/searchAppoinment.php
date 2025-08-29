<?php
include 'dbConnection.php';


?>

<!DOCTYPE html>
<!-- Designined by CodingLab | www.youtube.com/codinglabyt -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title> Drop Down Sidebar Menu | CodingLab </title>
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
        <div class="homeAddform">
        
                <div class="Addheading">
                    <h2>Search Appointment</h2>
                </div>
                
                        <div class="container">
                        <form action="" method="POST" name="search">
                        <div class="row">
                            <h4>Search Appointment :</h4>
                        </div>
                        <div class="row">
                            <label for="SearchInvoice">Search by Appointment Number / Phone Number / Name /email</label>
                            
                            <input type="text" id="searchdata" name="searchdata"  required="true">
                            
                        </div>

                        
                        <br>
                        <div class="row">
                        <input type="submit" name="search" class="button" value="Search">
                        </div>
                        </form>
                        
                        <?php
if(isset($_POST['search']))
{ 

$sdata=$_POST['searchdata'];
  ?>
  <h4 align="center">Result against "<?php echo $sdata;?>" keyword </h4> 
						<table class="table table-bordered"> 
							<thead> 
                <tr> 
                <th>NO</th> 
								<th>Appointment Number</th>
								<th>Name</th>
								<th>Mobile Number</th>
                <th>Email</th>
								<th>Appointment Date</th>
								<th>Appointment Time</th>
								<th>Action</th>
							</tr> 
							</thead> 
                            <tbody>
<?php
$ret=mysqli_query($connect,"select customers.name,customers.email,customers.phoneNumber,appointment.ID as bid,appointment.aptNumber,appointment.aptDate,appointment.aptTime,appointment.applyDate,appointment.status from appointment join customers on customers.ID=appointment.UserID where appointment.aptNumber like '%$sdata%'  || customers.phoneNumber like '%$sdata%' || customers.name like '%$sdata%'|| customers.email like '%$sdata%'");
$num=mysqli_num_rows($ret);
if($num>0){
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>

						 <tr> 
             <th scope="row"><?php echo $cnt;?></th> 
							<td><?php  echo $row['aptNumber'];?></td>
							<td><?php  echo $row['name'];?></td>
							<td><?php  echo $row['phoneNumber'];?></td>
              <td><?php  echo $row['email'];?></td>
							<td><?php  echo $row['aptDate'];?></td> 
							<td><?php  echo $row['aptTime'];?></td> 
							<td><a href="viewappointment.php?viewid=<?php echo $row['bid'];?>" class="btn btn-primary">View</a></td>
							 </tr>   <?php 
$cnt=$cnt+1;
} }
 else { ?>
  <tr>
    <td colspan="8"> No record found against this search</td>

  </tr>
   
<?php } }?>
</tbody> 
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
