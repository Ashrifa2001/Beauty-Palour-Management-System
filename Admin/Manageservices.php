<?php
/*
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
                    <h2>Manage Services</h2>
                </div>
                
                        <div class="container">
                        <div class="row">
                            
                            <h4>Services List:</h4>
                            </br>
                            </br>
                        </div>
                        <table class="table table-bordered">
                        <thead>
                          <tr>
                              <th>No</th>
                              <th>Service Name</th>
                              <th>Service Price</th>
                              <th>Creation Date</th>
                              <th>Action</th>
                              </tr>
                        </thead>

                        <tbody>
                           <?php
$ret=mysqli_query($connect,"select *from  service");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>
                              <tr> 
							<th scope="row"><?php echo $cnt;?></th>
							 <td><?php  echo $row['serviceName'];?></td> 
							 <td><?php  echo $row['Cost'];?></td>
							 <td><?php  echo $row['creationDate'];?></td>
               
							  <td>
						 	<a href="editServices.php?editid=<?php echo $row['serviceId'];?>" class="btn btn-primary">Edit</a>
						 	

						 	</td> </tr>   <?php 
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
</html>*/



include "./dbConnection.php";
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>Manage Services</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="styleAddcustomer.css">
  <link rel="stylesheet" href="tablelist.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <div class="sidebar close">
    <?php include_once('sidebar.php'); ?>
  </div>

  <section class="home-section">
    <?php include_once('dashead.php'); ?>

    <div class="homeAddform">
      <div class="Addheading">
        <h2>Manage Services</h2>
      </div>

      <div class="container">
        <div class="row">
          <h4>Services List:</h4>
        </div>
        <br><br>

        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Service Name</th>
              <th>Service Price</th>
              <th>Creation Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $ret = mysqli_query($connect, "SELECT * FROM service");
              $cnt = 1;
              while ($row = mysqli_fetch_array($ret)) {
            ?>
              <tr>
                <th scope="row"><?php echo $cnt; ?></th>
                <td><?php echo $row['serviceName']; ?></td>
                <td><?php echo $row['Cost']; ?></td>
                <td><?php echo $row['creationDate']; ?></td>
                <td>
                  <a href="editServices.php?editid=<?php echo $row['serviceId']; ?>" class="btn btn-primary">Edit</a>
                  <a href="Manageservices.php?delid=<?php echo $row['serviceId']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this service?');">Delete</a>
                </td>
              </tr>
            <?php 
              $cnt++;
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="homeAddcustomer">
      <?php include_once('dashfooter.php'); ?>
    </div>
  </section>

  <script src="script.js"></script>
</body>
</html>

<?php
if (isset($_GET['delid'])) {
  $sid = $_GET['delid'];
  $query = mysqli_query($connect, "DELETE FROM service WHERE serviceId = '$sid'");
  echo "<script>alert('Service deleted successfully');</script>";
  echo "<script>window.location.href='Manageservices.php'</script>";
}
?>
