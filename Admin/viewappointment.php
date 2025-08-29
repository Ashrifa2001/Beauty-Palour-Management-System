<?php
include 'dbConnection.php';
if(isset($_POST['submit']))
  {
    
    $cid=$_GET['viewid'];
    $remark=$_POST['remark'];
    $status=$_POST['status'];
   $query=mysqli_query($connect, "update  appointment set remark='$remark',status='$status' where ID='$cid'");
    if ($query) {
    
    echo '<script>alert("All remark has been updated.")</script>';
    echo "<script type='text/javascript'> document.location ='Allappointment.php'; </script>";
  }
  else
    {
      echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
}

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
                    <h2>View Appointment</h2>
                </div>
                
                        <div class="container">
                        
                        <div class="row">
                            <h4>View Appointment :</h4>
                        </div>
<?php
$cid=intval( $_GET['viewid']);
$ret=mysqli_query($connect,"select customers.name,customers.email,customers.phoneNumber,appointment.ID as bid,appointment.aptNumber,appointment.aptDate,appointment.aptTime,appointment.applyDate,appointment.remark,appointment.status,appointment.remarkDate from appointment join customers on customers.ID=appointment.UserID where appointment.ID='$cid'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>                      
    <table class="table table-bordered">
							<tr>
    <th>Appointment Number</th>
    <td><?php  echo $row['aptNumber'];?></td>
  </tr>
  <tr>
<th>Name</th>
    <td><?php  echo $row['name'];?> </td>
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
    <th>Status</th>
    <td> <?php  
if($row['status']=="")
{
  echo "Not Updated Yet";
}

if($row['status']=="Selected")
{
  echo "Selected";
}

if($row['status']=="Cancel")
{
  echo "Cancel";
}

     ?></td>
  </tr>
						</table>
						<table class="table table-bordered">
							<?php if($row['status']==""){ ?>


<form name="submit" method="post" enctype="multipart/form-data"> 

<tr>
    <th>Remark :</th>
    <td>
    <textarea name="remark" placeholder="" rows="3" cols="12" class="form-control wd-450" required="true">

    </textarea>
    </td>
</tr>

  <tr>
    <th>Status :</th>
    <td>
   <select name="status" class="form-control wd-450" required="true" >
     <option value="Selected" selected="true">Selected</option>
     <option value="Cancelled">Cancelled</option>
   </select></td>
  </tr>

  <tr align="center">
    <td colspan="2"><button type="submit" name="submit" class="btn btn-primary">Submit</button></td>
  </tr>
  </form>
<?php } else { ?>
						</table>
						<table class="table table-bordered">
							<tr>
    <th>Remark</th>
    <td><?php echo $row['remark']; ?></td>
  </tr>
<tr>
    <th>Status</th>
    <td><?php echo $row['status']; ?></td>
  </tr>

<tr>
<th>Remark date</th>
<td><?php echo $row['remarkDate']; ?>  </td></tr>

						</table>
						<?php } ?>
						<?php } ?>                    
                        
        
</div>
       

        
        </div>
        </section>
  <script src="script.js"></script>
</body>
</html>
