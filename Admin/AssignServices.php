<?php
 include "./dbConnection.php";
 if(isset($_POST['submit']))
 {
    $uid=intval($_GET['ID']);
    $Billingid=mt_rand(100000000, 999999999);
    $sid=$_POST['sids'];
    
    for($i=0;$i<count($sid);$i++)
    {
       $svid=$sid[$i];
        $sql = "SELECT * FROM  service WHERE serviceID='$svid'";
        $result = mysqli_query($connect,$sql);
        $row = mysqli_fetch_assoc($result);
        $sname=$row['serviceName'];
       $ret=mysqli_query($connect,"insert into invoice(userID,serviceID,BillingID,ServiceName) values('$uid','$svid','$Billingid','$sname');");
    
    
       echo '<script>alert("Invoice created successfully. Invoice number is "+"'.$Billingid.'")</script>';
       echo "<script>window.location.href ='invoice.php'</script>";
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
                    <h2>Assign Services</h2>
                </div>
                
                        <div class="container">
                        <div class="row">
                            
                            <h4>Assign Services:</h4>
                            </br>
                            </br>
                        </div>
                        <form action="" method="post">
                        <table class="table table-bordered">
                        <thead>
                          <tr>
                              <th>No</th>
                              <th>Service Name</th>
                              <th>Service Price</th>
                              <th>Action</th>
                              
                              </tr>
                        </thead>

                        <tbody>
                              <?php
                              
        

                              // read all row from database table
                              $ret=mysqli_query($connect,"select *from  service");
                                $cnt=1;
                                while ($row=mysqli_fetch_array($ret)) {

                                ?>
                              

                                  <tr>
                                  <th scope="row"><?php echo $cnt;?></th> 
                                  <td><?php echo $row["serviceName"]; ?></td>
                                  <td><?php echo $row["Cost"]; ?></td>
                                  <td><input type="checkbox" name="sids[]" value="<?php  echo $row['serviceId'];?>" ></td> 
                                  </tr>

                              <?php
                              $cnt=$cnt+1;
                              }
                            
                              ?>
                              <tr>
                              <td colspan="4" align="center">
                              <button type="submit" name="submit" class="btn btn-primary">Submit</button>		
                             </td>
                            </tr>
                          </tbody>

                        </table>
                        </form>

                        </div>
        </div>
        <div class="homeAddcustomer">
            <?php include_once('dashfooter.php');?>
        </div>
    
    </section>
  <script src="script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>
