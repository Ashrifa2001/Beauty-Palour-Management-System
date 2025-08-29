<?php
session_start();
error_reporting(0);
include ("./Admin/dbConnection.php");
if (strlen($_SESSION['bpmsuid']==0)) {
  header('location:logout.php');
  } else{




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

        <?php include_once('C-header.php');?>

        <!-- Header Section Ends Here -->

        <!-- Services Body Section -->
        <section class="hero-section">
            <div class="pink-overlay"></div>
        </section>
        <div class="p-map">
            <h2>Invoice History</h2>
            <div class="pathway">
                <div class="path"><a href="./appoinment.php">home</a><i class="fa-solid fa-greater-than"></i></div>
                <div class="path"><span>Invoice History</span><i class="fa-solid fa-greater-than"></i></div>
            </div>
        </div>


        <!-- Services Information -->
        <section class="info serv-info">
            <span class="watermark serv-watermark">History</span>
            <h5>History</h5>
            <h2>Invoice History</h2>
            
            <table class="table" border="1">
                            <thead >
                                <tr> 
                                <th>NO</th> 
                                <th>Invoice Id</th> 
                                <th>Customer Name</th>
                                <th>Customer Mobile Number</th>
                                <th>Invoice Date</th> 
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                               
                                <tr>
                                    <?php
                                   $userid= $_SESSION['bpmsuid'];
 $query=mysqli_query($connect,"select distinct customers.ID as uid, customers.name,customers.email,customers.phoneNumber,invoice.BillingID,date(invoice.postingDate) as PostingDate  from  customers   
    join invoice on customers.ID=invoice.userID where customers.ID='$userid'order by invoice.ID desc");
$cnt=1;
              while($row=mysqli_fetch_array($query))
              { ?>
               <tr> 
                            <th scope="row"><?php echo $cnt;?></th> 
                            <td><?php  echo $row['BillingID'];?></td>
                            <td><?php  echo $row['name'];?> </td>
                            <td><?php  echo $row['phoneNumber'];?></td>
                            <td><?php  echo $row['PostingDate'];?></td> 
                                <td><button><a href="C-viewinvoice.php?Cinvoiceid=<?php  echo $row['BillingID'];?>" class="btn btn-info">View</a></button></td> 

                          </tr><?php $cnt=$cnt+1; } ?>
                             
                            </tbody>
                        </table>
        </section>

        <!-- Services Body Section Ends Here -->


        <!-- Footer Starts -->
        <footer>
        <?php include_once('C-footer.php');?>
        </footer>

        <!-- Footer Ends Here -->
    </div>
</body>

</html><?php } ?>