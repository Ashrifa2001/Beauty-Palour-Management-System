<?php
 include "./dbConnection.php";

 

?>


<!DOCTYPE html>
<!-- Designined by CodingLab | www.youtube.com/codinglabyt -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title> Dashboard| CodingLab </title>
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
                    <h2>Customer List</h2>
                </div>
                
                        <div class="container">
                        <div class="row">
                            
                            <h4>Customer List:</h4>
                            </br>
                            </br>
                        </div>
                        <table>
                        <thead>
                          <tr>
                              <th>ID</th>
                              <th>Customer Name</th>
                              <th>Mobile Number</th>
                              <th>Email</th>
                              <th>Creation Date</th>
                              <th>Action</th>
                              </tr>
                        </thead>

                        <tbody>
                              <?php
                              
        

                              // read all row from database table
                              $ret=mysqli_query($connect,"select *from  customers");
                                $cnt=1;
                                while ($row=mysqli_fetch_array($ret)) {

                                ?>
                              

                                  <tr>
                                  <td scope="row"><?php echo $cnt;?></td>
                                  <td><?php echo $row["name"]; ?></td>
                                  <td><?php echo $row["phoneNumber"]; ?></td>
                                  <td><?php echo $row["email"]; ?></td>
                                  <td><?php echo $row["creationDate"]; ?></td>
                                  <td>
                                  
                                  <a class="btn-btn-primary btn-sm" href="EditCustomer.php?ID=<?php echo $row["ID"]; ?>">Edit</a>
                                  ||
                                  <a class="btn-btn-primary btn-sm" href="AssignServices.php?ID=<?php echo $row["ID"]; ?>">Assign Services</a>
                                  ||
                                  <a class="btn-btn-primary btn-sm" href="delete.php?ID=<?php echo $row["ID"]; ?>">Delete</a>
                                  
                                  </td>
                                  </tr>
                              <?php
							  $cnt=$cnt+1;
                              }
                              
                              ?>
							
                          </tbody>

                        </table>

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
