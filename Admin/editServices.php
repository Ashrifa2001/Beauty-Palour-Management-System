<?php  
/*
include 'dbConnection.php';
if(isset($_POST['submit']))
  {
    $sername=$_POST['service-name'];
    $description=$_POST['description'];
    $cost=$_POST['cost'];
   
 $eid=$_GET['editid'];
     
    $query=mysqli_query($connect, "update  service set serviceName='$sername', Cost='$cost', ServiceDescription='$description' where serviceId='$eid' ");
  
    if ($query) {
        echo "<script>alert('Service has been Updated.');</script>";
        echo "<script>window.location.href = 'Manageservices.php'</script>"; 
  }
  else
    {
        echo "<script>alert('Something Went Wrong. Please try again.');</script>";
        echo "<script>window.location.href = 'editServices.php'</script>"; 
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
                    <h2>Edit Services</h2>
                </div>
                
                        <div class="container">
                        <form method="post">
                        
                        <div class="row">
                            
                            <h4>Parlour Services :</h4>
                            
                        </div>
                          
                        <?php
 $cid=$_GET['editid'];
$ret=mysqli_query($connect,"select * from  service where serviceId='$cid'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?> 
                           
                        <div class="row">
                            <div class="col-25">
                            <label for="fname">Service Name</label>
                            </div>
                            <div class="col-75">
                            <input type="text" id="service-name" name="service-name"  value="<?php  echo $row['serviceName'];?>"  required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-25">
                            <label for="text">Cost</label>
                            </div>
                            <div class="col-75">
                            <input type="number" id="cost" name="cost" value="<?php  echo $row['Cost'];?>" min="0" required>
                            
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-25">
                            <label for="text">Discription</label>
                            </div>
                            <div class="col-75">
                            <textarea name="description"  style="height:150px" required="true" spellcheck="true"  >
                            <?php  echo $row['ServiceDescription'];?>
                            </textarea>
                            </div>
                        </div>
                        <?php } ?>
                        <br>
                        <div class="row">
                            <input type="submit" name="submit" value="Update">
                        </div>
                        </form>
                        </div>
        
 
        </div>

        <div class="homeAddcustomer">
            <?php include_once('dashfooter.php');?>
        </div>
    
    </section>
  <script src="script.js"></script>

</body>
</html>
*/


include 'dbConnection.php';

if (isset($_POST['submit'])) {
    $sername = $_POST['service-name'];
    $description = $_POST['description'];
    $cost = $_POST['cost'];
    $eid = $_GET['editid'];

    // Handle image upload
    $imgName = $_FILES["image"]["name"];
    $tempImg = $_FILES["image"]["tmp_name"];

    if (!empty($imgName)) {
        $targetDir = "images/";
        $newImgName = time() . "_" . basename($imgName);
        $targetFilePath = $targetDir . $newImgName;

        move_uploaded_file($tempImg, $targetFilePath);

        $query = mysqli_query($connect, "UPDATE service SET serviceName='$sername', Cost='$cost', ServiceDescription='$description', image='$newImgName' WHERE serviceId='$eid'");
    } else {
        $query = mysqli_query($connect, "UPDATE service SET serviceName='$sername', Cost='$cost', ServiceDescription='$description' WHERE serviceId='$eid'");
    }

    if ($query) {
        echo "<script>alert('Service has been Updated.');</script>";
        echo "<script>window.location.href = 'Manageservices.php'</script>";
    } else {
        echo "<script>alert('Something Went Wrong. Please try again.');</script>";
        echo "<script>window.location.href = 'editServices.php'</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Edit Services</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styleAddcustomer.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link rel='stylesheet' href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'>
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
            <h2>Edit Services</h2>
        </div>

        <div class="container">
            <form method="post" enctype="multipart/form-data">
                <?php
                $cid = $_GET['editid'];
                $ret = mysqli_query($connect, "SELECT * FROM service WHERE serviceId='$cid'");
                $row = mysqli_fetch_array($ret);
                ?>

                <div class="row">
                    <div class="col-25"><label>Service Name</label></div>
                    <div class="col-75">
                        <input type="text" name="service-name" value="<?php echo $row['serviceName']; ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-25"><label>Cost</label></div>
                    <div class="col-75">
                        <input type="number" name="cost" value="<?php echo $row['Cost']; ?>" min="0" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-25"><label>Description</label></div>
                    <div class="col-75">
                        <textarea name="description" style="height:150px" required><?php echo $row['ServiceDescription']; ?></textarea>
                    </div>
                </div>

                <div class="row">
                    <div class="col-25"><label>Current Image</label></div>
                    <div class="col-75">
                        <?php if ($row['image']) { ?>
                            <img src="images/<?php echo $row['image']; ?>" width="150" height="100">
                        <?php } else { ?>
                            <p>No image uploaded.</p>
                        <?php } ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-25"><label>New Image (optional)</label></div>
                    <div class="col-75">
                        <input type="file" name="image" accept="image/*">
                    </div>
                </div>

                <br>
                <div class="row">
                    <input type="submit" name="submit" value="Update">
                </div>
            </form>
        </div>
    </div>

    <div class="homeAddcustomer">
        <?php include_once('dashfooter.php'); ?>
    </div>
</section>

<script src="script.js"></script>
</body>
</html>




