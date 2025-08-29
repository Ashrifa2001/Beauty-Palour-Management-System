<?php
$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "beauty_system";

// Create connection
$connect = new mysqli($host, $dbusername, $dbpassword, $dbname);

// Check connection
if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

// Update logic
if (isset($_POST['update'])) {
    $adName = $_POST['adName'];
    $UserName = $_POST['UserName'];
    $adEmail = $_POST['adEmail'];
    $phoneNumber = $_POST['phoneNumber'];

    $updateQuery = "UPDATE admin_details 
                    SET adName='$adName', 
                        UserName='$UserName', 
                        adEmail='$adEmail', 
                        phoneNumber='$phoneNumber' 
                    WHERE ID=1";

    if (mysqli_query($connect, $updateQuery)) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='Adminprofile.php';</script>";
    } else {
        echo "<script>alert('Failed to update profile');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile Update</title>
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
                <h2>Admin Profile</h2>
            </div>

            <div class="container">
                <form method="post" action="">
                    <div class="row">
                        <h4>Update Profile :</h4>
                    </div>

                    <?php
                    $query = mysqli_query($connect, "SELECT * FROM admin_details WHERE ID='1'");
                    while ($row = mysqli_fetch_array($query)) {
                    ?>     
                    <div class="row">
                        <div class="col-25">
                            <label for="adName">Admin Name</label>
                        </div>
                        <div class="col-75">
                            <input type="text" name="adName" value="<?php echo $row['adName']; ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-25">
                            <label for="UserName">User Name</label>
                        </div>
                        <div class="col-75">
                            <input type="text" name="UserName" value="<?php echo $row['UserName']; ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-25">
                            <label for="adEmail">Email</label>
                        </div>
                        <div class="col-75">
                            <input type="email" name="adEmail" value="<?php echo $row['adEmail']; ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-25">
                            <label for="phoneNumber">Mobile Number</label>
                        </div>
                        <div class="col-75">
                            <input type="tel" name="phoneNumber" value="<?php echo $row['phoneNumber']; ?>" pattern="[0-9]{10}" required>
                        </div>
                    </div>
                    <?php } ?>

                    <br>
                    <div class="row">
                        <input type="submit" class="button" name="update" value="Update">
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
