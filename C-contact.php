<?php
$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "beauty_system";



// Create connection
$connect = new mysqli ($host, $dbusername, $dbpassword, $dbname);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPMS || Contact</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./CSS/main.css">
</head>

<body>
    <div class="container">
        <!-- Header Section Starts Here -->
        <?php include_once('C-header.php');?>

        <!-- Header Section Ends Here -->

        <!-- Contact Body Section -->
        <section class="hero-section">
            <div class="pink-overlay"></div>
        </section>
        <div class="p-map">
            <h2>contact us</h2>
            <div class="pathway">
                <div class="path"><a href="./appoinment.php">home</a><i class="fa-solid fa-greater-than"></i></div>
                <div class="path"><span>contact</span><i class="fa-solid fa-greater-than"></i></div>
            </div>
        </div>


        <!-- Contact Information -->
        <section class="contact-info">
            <div class="info-box con-address">
                <div class="icon address-icon">
                    <i class="fa-solid fa-signs-post"></i>
                </div>
                <h4>address</h4>
                <?php
                    $query=mysqli_query($connect,"select * from pages where PageType='ContactUs' ");
                    $cnt=1;
                    while ($row=mysqli_fetch_array($query)) {

                    ?>
                   <p> <?php  echo substr($row['parlorAddress'],0,200);?></p>
                   <?php } ?>
            </div>
            <div class="info-box con-num">
                <div class="icon contact-icon">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <h4>contact number</h4>
                <?php
                    $query=mysqli_query($connect,"select * from pages where PageType='ContactUs' ");
                    $cnt=1;
                    while ($row=mysqli_fetch_array($query)) {

                    ?>
                   <p> <?php  echo substr($row['mobileNumber'],0,200);?></p>
                   <?php } ?>
            </div>
            <div class="info-box con-email">
                <div class="icon email-icon">
                    <i class="fa-solid fa-paper-plane"></i>
                </div>
                <h4>email address</h4>
                <?php
                    $query=mysqli_query($connect,"select * from pages where PageType='ContactUs' ");
                    $cnt=1;
                    while ($row=mysqli_fetch_array($query)) {

                    ?>
                   <p> <?php  echo substr($row['Email'],0,200);?></p>
                   <?php } ?>
            </div>
            <div class="info-box con-time">
                <div class="icon time-icon">
                    <i class="fa-solid fa-earth-americas"></i>
                </div>
                <h4>timing</h4>
                <?php
                    $query=mysqli_query($connect,"select * from pages where PageType='ContactUs' ");
                    $cnt=1;
                    while ($row=mysqli_fetch_array($query)) {

                    ?>
                   <p> <?php  echo substr($row['Timing'],0,200);?></p>
                   <?php } ?>
            </div>
        </section>

        <!-- Contact Body Section Ends Here -->


        <!-- Footer Starts -->
        <footer>
        <?php include_once('C-footer.php');?>
        </footer>

        <!-- Footer Ends Here -->
    </div>
</body>

</html>