<?php
include 'dbConnection.php';

if(isset($_POST['pagetitle'])&&isset($_POST['pagearea'])){
  $pageTitle = $_POST['pagetitle'];
  $pageArea = $_POST['pagearea'];

  $sql = "UPDATE pages set pageTitle='$pageTitle', pageDescription='$pageArea' WHERE pageId=1";
  $result = mysqli_query($connect,$sql);

  if($result)
  {
    echo '<script>alert("Updated Successfully!!")</script>';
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
                    <h2>About Us</h2>
                </div>
                
                        <div class="container">
                        <form action="aboutus.php" method="POST">
                        <div class="row">
                            <h4>Update About Us :</h4>
                        </div>
                        <?php
                        $query=mysqli_query($connect,"select * from pages where PageType='aboutUS' ");
                        $cnt=1;
                        while ($row=mysqli_fetch_array($query)) {

                        ?>

                            <div class="row">
                            <div class="col-25">
                            <label for="fname">Page Title</label>
                            </div>
                            <div class="col-75">
                            <input type="text" id="pagetitle" name="pagetitle" value="<?php  echo $row['pageTitle'];?>" required="true">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-25">
                            <label for="text">Page Description</label>
                            </div>
                            <div class="col-75">
                            <textarea id="pagearea" name="pagearea"  style="height:150px" required="true" spellcheck="true" ><?php  echo $row['pageDescription'];?></textarea>
                             
                            </div>
                        </div>
                        <?php } ?>
                        <br>
                        <div class="row">
                        <input type="submit" class="button" value="Update">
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
