<?php
 include "./dbConnection.php";
$InID = $_GET["delid"];
 $sql = "DELETE FROM `invoice` WHERE BillingID = $InID";
 $result = mysqli_query($connect, $sql);
 
 if ($result) {
     echo "<script>alert(' Deleted successfully.');</script>";
     echo "<script>window.location.href ='invoice.php'</script>";
 } else {
     echo "<script>alert('Something Went Wrong. Please try again.');</script>" .mysqli_error($connect);
 }
 ?>