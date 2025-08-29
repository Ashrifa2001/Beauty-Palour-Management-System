<?php
    include "./dbConnection.php";
    $ID = $_GET["ID"];
    if(isset($_POST['update']))
    {

        $password =( $_POST['password']);
        $cpassword =( $_POST['cpassword']);
    if($password==$cpassword){


        $fullName = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $gender = $_POST['gender'];
       $password =( $_POST['password']);
       
        $sql = "UPDATE `customers` SET `name`='$fullName',`email`='$email',`phoneNumber`='$phone',`gender`='$gender',`password`='$password' WHERE ID = $ID";
        $result = mysqli_query($connect,$sql);
        if ($result)
                {
                    echo "<script>alert(' Update successfully.');</script>";
                    echo "<script>window.location.href ='Customerlist.php'</script>";
                } else
                {
                    echo "<script>alert('Something Went Wrong. Please try again.');</script>" .mysqli_error($connect);
                }
    }
    else{
       echo "<script>alert(' check current password.');</script>"; 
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
                    <h2>Edit Customer Details</h2>
                </div>

                             
   
                                                
                        <div class="container">
                        <form action="" method="POST">
                        
                        <div class="row">
                            
                            <h4>Parlour Customer :</h4>
                            
                        </div>
                           
                        <?php
                             $ID=$_GET['ID'];
                             $ret=mysqli_query($connect,"select * from  customers where ID='$ID'");
                             $cnt=1;
                            while ($row=mysqli_fetch_array($ret)) {
                                ?> 
                        <div class="row">
                            <div class="col-25">
                            <label for="fname">Full Name</label>
                            </div>
                            <div class="col-75">
                            <input type="text" id="customer-name" name="name" pattern="[a-z A-Z]{1,}" placeholder="Full Name" value="<?php echo $row['name'] ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-25">
                            <label for="text">Email</label>
                            </div>
                            <div class="col-75">
                            <input type="email" id="customer-email" name="email" placeholder="Email" value="<?php echo $row['email'] ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-25">
                            <label for="tel">Mobile Number</label>
                            </div>
                            <div class="col-75">
                            <input type="tel" id="customer-phone" name="phone" placeholder="Mobile Number"pattern="[0-9]{10}" value="<?php echo $row['phoneNumber'] ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-25">
                            <label for="gender">Gender</label>
                            </div>
                            <div class="col-75">
                               
                                <input type="radio" id="male" name="gender" value="male" <?php echo ($row["gender"] == 'Male') ? "checked" : ""; ?>>
                                <label for="male">Male</label>
                                
                                <input type="radio" id="female" name="gender" value="female" <?php echo ($row["gender"] == 'Female') ? "checked" : ""; ?>>
                                <label for="female">Female</label>
                               
                                <input type="radio" id="other" name="gender" value="other" <?php echo ($row["gender"] == 'Other') ? "checked" : ""; ?>>
                                <label for="other">Other</label>
                            
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-25">
                            <label for="Password">Password</label>
                            </div>
                            <div class="col-75">
                            <input type="password" id="password" name="password" value="<?php echo $row['password'] ?>"  required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-25">
                            <label for="cpassword">Confirm Password</label>
                            </div>
                            <div class="col-75">
                            <input type="password" id="cpassword" name="cpassword" value="<?php echo $row['password'] ?>"  required>
                            </div>
                        </div>
                        <br>
                        <?php } ?>
                        <div class="row">
                            <input type="submit" name="update" value="Update">
                           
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
