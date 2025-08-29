<?php /*
include 'dbConnection.php';
if(isset($_POST['add']))
{
  $sername=$_POST['service-name'];
  $description=$_POST['description'];
  $cost=$_POST['cost'];
 

   
  $query=mysqli_query($connect, "insert into  service(serviceName,Cost,ServiceDescription) value('$sername','$cost',' $description')");
  if ($query) {
      echo "<script>alert('Service has been added.');</script>"; 
          echo "<script>window.location.href = 'Addservices.php'</script>";   
  
}
else
  {
  echo "<script>alert('Something Went Wrong. Please try again.');</script>";  
  echo "<script>window.location.href = 'Addservices.php'</script>"; 	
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
                    <h2>Add Services</h2>
                </div>
                
                        <div class="container">
                        <form method="post">
                        
                        <div class="row">
                            
                            <h4>Parlour Services :</h4>
                            
                        </div>
                           
                           
                        <div class="row">
                            <div class="col-25">
                            <label for="fname">Service Name</label>
                            </div>
                            <div class="col-75">
                            <input type="text" id="service-name" name="service-name" placeholder="Service Name" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-25">
                            <label for="text">Cost</label>
                            </div>
                            <div class="col-75">
                            <input type="number" id="cost" name="cost" placeholder="Cost" min="0" required>
                            
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-25">
                            <label for="text">Discription</label>
                            </div>
                            <div class="col-75">
                            <textarea name="description" placeholder="" rows="5" cols="15" class="form-control wd-450" required="true">
                            </textarea>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <input type="submit" name="add" value="Add">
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
</html>*/

include 'dbConnection.php';

if (isset($_POST['add'])) {
    $sername = $_POST['service-name'];
    $description = $_POST['description'];
    $cost = $_POST['cost'];

    // Image Upload Handling
    $image = $_FILES["image"]["name"];
    $extension = substr($image, strlen($image) - 4, strlen($image));
    $allowed_extensions = array(".jpg", "jpeg", ".png", ".gif");

    if (!in_array($extension, $allowed_extensions)) {
        echo "<script>alert('Invalid format. Only jpg / jpeg / png / gif allowed');</script>";
    } else {
        $newimage = md5($image) . time() . $extension;
        $uploadPath = "images/" . $newimage;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadPath)) {
            $query = mysqli_query($connect, "INSERT INTO service(serviceName, Cost, ServiceDescription, Image) 
                                             VALUES('$sername', '$cost', '$description', '$newimage')");

            if ($query) {
                echo "<script>alert('Service has been added.');</script>";
                echo "<script>window.location.href = 'Addservices.php'</script>";
            } else {
                echo "<script>alert('Something Went Wrong. Please try again.');</script>";
                echo "<script>window.location.href = 'Addservices.php'</script>";
            }
        } else {
            echo "<script>alert('Failed to upload image.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>Add Services | BPMS</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="styleAddcustomer.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
      <h2>Add Services</h2>
    </div>

    <div class="container">
      <form method="post" enctype="multipart/form-data">
        <div class="row">
          <h4>Parlour Services :</h4>
        </div>

        <div class="row">
          <div class="col-25">
            <label for="service-name">Service Name</label>
          </div>
          <div class="col-75">
            <input type="text" id="service-name" name="service-name" placeholder="Service Name" required>
          </div>
        </div>

        <div class="row">
          <div class="col-25">
            <label for="cost">Cost</label>
          </div>
          <div class="col-75">
            <input type="number" id="cost" name="cost" placeholder="Cost" min="0" required>
          </div>
        </div>

        <div class="row">
          <div class="col-25">
            <label for="description">Description</label>
          </div>
          <div class="col-75">
            <textarea name="description" rows="5" cols="15" class="form-control wd-450" required></textarea>
          </div>
        </div>

        <div class="row">
          <div class="col-25">
            <label for="image">Service Image</label>
          </div>
          <div class="col-75">
            <input type="file" id="image" name="image" accept="image/*" required>
          </div>
        </div>

        <br>
        <div class="row">
          <input type="submit" name="add" value="Add">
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
