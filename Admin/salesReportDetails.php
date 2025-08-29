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
        <div class="homeAddform">
                <div class="Addheading">
                    <h2>Sales Reports</h2>
                </div>
                 
                        <div class="container">
                        <?php
$fdate=$_POST['fromdate'];
$tdate=$_POST['todate'];
$rtype=$_POST['requesttype'];
?>
<?php if($rtype=='mtwise'){
$month1=strtotime($fdate);
$month2=strtotime($tdate);
$m1=date("F",$month1);
$m2=date("F",$month2);
$y1=date("Y",$month1);
$y2=date("Y",$month2);
    ?>
                        
                        <div class="row">
                            
                            <h4>Sales Report Month Wise:</h4>
                            </br>
                            </div>
                            </br>
                            <div class="row">
                            <h5 align="center" style="color:green">Sales Report  from <?php echo $m1."-".$y1;?> to <?php echo $m2."-".$y2;?></h5>
                            <hr />
                            </br>
                            </br>
                        </div>
                        
                        <table class="table table-bordered">
                        
                        <thead>
                        <tr>
                            <th>NO</th>
                            <th>Month / Year </th>
                            <th>Sales</th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php
$ret=mysqli_query($connect,"select month(postingDate) as lmonth,year(postingDate) as lyear,sum(Cost) as totalprice from  invoice join service on service.serviceId= invoice.serviceID where date(invoice.postingDate) between '$fdate' and '$tdate' group by lmonth,lyear");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>

						<tr> 
                        <td><?php echo $cnt;?></td>
                        <td><?php  echo $row['lmonth']."/".$row['lyear'];?></td>
                        <td><?php  echo $total=$row['totalprice'];?></td>

                        </tr> 
<?php
@$ftotal+=$total;
$cnt++;
}?>

                <tr>
                <td colspan="2" align="center">Total </td>
                <td><?php  echo $ftotal;?></td>
                </tr>

                        </tbody>                       
                        </table>
                       
                        <?php } else {
$year1=strtotime($fdate);
$year2=strtotime($tdate);
$y1=date("Y",$year1);
$y2=date("Y",$year2);
 ?>


                            <div class="row">
                            
                            <h4>Sales Report Year Wise:</h4>
                            </br>
                            </div>
                            </br>
                            <div class="row">
                            <h5 align="center" style="color:green">Sales Report  from <?php echo $y1;?> to <?php echo $y2;?></h5>
                            <hr />
                            </br>
                            </br>
                        </div>
                        
                        <table class="table table-bordered">
                        
                        <thead>
                        <tr>
                            <th>NO</th>
                            <th>Year </th>
                            <th>Sales</th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php
$ret=mysqli_query($connect,"select year(postingDate) as lyear,sum(Cost) as totalprice from  invoice join service on service.serviceId= invoice.serviceID where date(invoice.postingDate) between '$fdate' and '$tdate' group by lyear");

$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>

                    <tr>
                    <td><?php echo $cnt;?></td>
                    <td><?php  echo $row['lyear'];?></td>
                    <td><?php  echo $total=$row['totalprice'];?></td>
                    </tr>
<?php
@$ftotal+=$total;
$cnt++;
}?>

                <tr>
                <td colspan="2" align="center">Total </td>
                <td><?php  echo $ftotal;?></td>
                </tr>

                        </tbody>                       
                        </table>
                        <?php } ?>	
        </div>
        </div>
        <div class="homeAddcustomer">
            <?php include_once('dashfooter.php');?>
        </div>
    
    </section>
  <script src="script.js"></script>

</body>
</html>
