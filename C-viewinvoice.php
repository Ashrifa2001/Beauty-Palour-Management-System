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
            
            <?php
    $invid=intval($_GET['Cinvoiceid']);
$ret=mysqli_query($connect,"select DISTINCT  date(invoice.postingDate) as invoicedate,customers.name,customers.email,customers.phoneNumber,customers.creationDate
from  invoice 
join customers on customers.ID=invoice.userID 
where invoice.BillingID='$invid'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>              
                
                    <div class="table-responsive bs-example widget-shadow"id="exampl">
                        <h4>Invoice NO : <?php echo $invid;?></h4>
                        <table class="table table-bordered"width="100%" border="1"> 
<tr>
<th colspan="6">Customer Details</th>   
</tr>
                             <tr> 
                                <th>Name</th> 
                                <td><?php echo $row['name']?></td> 
                                <th>Contact no.</th> 
                                <td><?php echo $row['phoneNumber']?></td>
                                <th>Email </th> 
                                <td><?php echo $row['email']?></td>
                            </tr> 
                             <tr> 
                                <th>Registration Date</th> 
                                <td><?php echo $row['creationDate']?></td> 
                                <th>Invoice Date</th> 
                                <td colspan="3"><?php echo $row['invoicedate']?></td> 
                            </tr> 
<?php }?>
</table> 
<table class="table table-bordered" width="100%" border="1"> 
<tr>
<th colspan="3">Services Details</th>   
</tr>
<tr>
<th>NO</th>  
<th>Service</th>
<th>Cost</th>
</tr>

<?php
$ret=mysqli_query($connect,"select service.serviceName,service.Cost  
from  invoice
join service on service.serviceId=invoice.serviceID 
where invoice.BillingID='$invid'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
    ?>

<tr>
<th><?php echo $cnt;?></th>
<td><?php echo $row['serviceName']?></td>   
<td><?php echo $subtotal=$row['Cost']?></td>
</tr>
<?php 
$cnt=$cnt+1;
$gtotal+=$subtotal;
} ?>

<tr>
<th colspan="2" style="text-align:center">Grand Total</th>
<th><?php echo $gtotal?></th>   

</tr>
</table>
  <p style="margin-top:1%"  align="center">
  <i class="fa fa-print fa-2x" style="cursor: pointer;"  OnClick="CallPrint(this.value)" ></i>
</p>
                    </div> </div>
                
    
        </section>
       
        <!-- Services Body Section Ends Here -->


        <!-- Footer Starts -->
        <footer>
        <?php include_once('C-footer.php');?>
        </footer>

        <!-- Footer Ends Here -->
    </div>
   
    <script>
function CallPrint(strid) {
var prtContent = document.getElementById("exampl");
var WinPrint = window.open('', '', 'left=0,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0');
WinPrint.document.write(prtContent.innerHTML);
WinPrint.document.close();
WinPrint.focus();
WinPrint.print();
WinPrint.close();
}
</script>
</body>

</html><?php } ?>