<?php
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
        <div class="homeAddform" id="exampl">
                <div class="Addheading" >
                    <h2>Invoice Details</h2>
                </div>
                <?php
                $invid=intval($_GET['invoiceid']);
$ret=mysqli_query($connect,"select DISTINCT  date(invoice.postingDate) as invoicedate,customers.name,customers.email,customers.phoneNumber,customers.creationDate
	from  invoice 
	join customers on customers.ID=invoice.userID 
	where invoice.BillingID='$invid'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>			
                
                        <div class="container">
                        <div class="row">
                            
                            <h4>Invoice NO      :       <?php echo $invid;?></h4>
                            </br>
                            </br>
                        </div>
                        <table class="table table-bordered" width="100%" border="1">
                        <tr>
                        <th colspan="6">Customer Details</th>   
                        </tr>
                        <tr> 
                                <th>Name</th> 
                                <td><?php echo $row['name']?></td> 
                                <th>Contact No.</th> 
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
                        <th>No</th>  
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
                            @$total+=$subtotal;
                            } ?>

                            <tr>
                            <th colspan="2" style="text-align:center">Grand Total</th>
                            <th><?php echo $total?></th>   

                            </tr>
                                  

                        </table>

                        <p style="margin-top:1%"  align="center">
                        <i class="fa fa-print fa-2x" style="cursor: pointer;"  OnClick="CallPrint(this.value)" ></i>
                        </p>

                        </div>
        </div>
        <div class="homeAddcustomer">
            <?php include_once('dashfooter.php');?>
        </div>
    
    </section>
  <script src="script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  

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
</html>
