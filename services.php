<?php




/*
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
    <title>BPMS || Services</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./CSS/main.css">
</head>

<body>
    <div class="container">
        <!-- Header Section Starts Here -->

        <?php include_once('header.php');?>

        <!-- Header Section Ends Here -->

        <!-- Services Body Section -->
        <section class="hero-section">
            <div class="pink-overlay"></div>
        </section>
        <div class="p-map">
            <h2>services</h2>
            <div class="pathway">
                <div class="path"><a href="./index.php">home</a><i class="fa-solid fa-greater-than"></i></div>
                <div class="path"><span>services</span><i class="fa-solid fa-greater-than"></i></div>
            </div>
        </div>


       <!-- Services Information -->
<section class="info serv-info">
    <span class="watermark serv-watermark">pricing</span>
    <h5>pricing</h5>
    <h2>our services prices</h2>
    <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p>

    <div class="service-cards" style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center; margin-top: 40px;">
        <?php
        $host = "localhost";
        $dbusername = "root";
        $dbpassword = "";
        $dbname = "beauty_system";

        $connection = new mysqli($host, $dbusername, $dbpassword, $dbname);

        if ($connection->connect_error) {
            die("Connection failed: " . $connection->connect_error);
        }

        $sql = "SELECT * FROM service";
        $result = $connection->query($sql);

        if (!$result) {
            die("Invalid query: " . $connection->connect_error);
        }

        while ($row = $result->fetch_assoc()) {
            echo '
            <div class="service-card" style="width: 300px; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 20px; text-align: center;">
                <img src="images/' . $row["Image"] . '" alt="' . $row["serviceName"] . '" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
                <h3 style="margin: 15px 0 10px;">' . $row["serviceName"] . '</h3>
                <p style="font-size: 14px; color: #666;">' . $row["ServiceDescription"] . '</p>
                <p style="color: hotpink; font-weight: bold; margin-top: 10px;">$' . $row["Cost"] . '</p>
            </div>';
        }
        ?>
    </div>
</section>


        <!-- Services Body Section Ends Here -->


        <!-- Footer Starts -->
        <footer>
        <?php include_once('footer.php');?>
        </footer>

        <!-- Footer Ends Here -->
    </div>
</body>

</html>*/







// Database connection with consistent variable name
$connect = new mysqli("localhost", "root", "", "beauty_system");

if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPMS || Services</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./CSS/main.css">
</head>

<body>
    <div class="container">
        <!-- Header Section Starts Here -->
        <?php include_once('header.php'); ?>
        <!-- Header Section Ends Here -->

        <!-- Services Body Section -->
        <section class="hero-section">
            <div class="pink-overlay"></div>
        </section>
        <div class="p-map">
            <h2>services</h2>
            <div class="pathway">
                <div class="path"><a href="./index.php">home</a><i class="fa-solid fa-greater-than"></i></div>
                <div class="path"><span>services</span><i class="fa-solid fa-greater-than"></i></div>
            </div>
        </div>

        <!-- Services Information -->
        <section class="info serv-info">
            <span class="watermark serv-watermark">pricing</span>
            <h5>pricing</h5>
            <h2>our services prices</h2>
            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p>

            <div class="service-cards" style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center; margin-top: 40px;">
                <?php
                $sql = "SELECT * FROM service";
                $result = $connect->query($sql);

                if (!$result) {
                    die("Invalid query: " . $connect->connect_error);
                }

                while ($row = $result->fetch_assoc()) {
    echo '
    <div class="service-card" style="width: 300px; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 20px; text-align: center;">
        <img src="Admin/Images/' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["serviceName"]) . '" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
        <h3 style="margin: 15px 0 10px;">' . htmlspecialchars($row["serviceName"]) . '</h3>
        <p style="font-size: 14px; color: #666;">' . htmlspecialchars($row["ServiceDescription"]) . '</p>
        <p style="color: hotpink; font-weight: bold; margin-top: 10px;">RS.' . htmlspecialchars($row["Cost"]) . '</p>
    </div>';
                }
                ?>
            </div>
          </section>

        <!-- Footer Starts -->
        <footer>
            <?php include_once('footer.php'); ?>
        </footer>
        <!-- Footer Ends Here -->
    </div>
</body>

</html>
