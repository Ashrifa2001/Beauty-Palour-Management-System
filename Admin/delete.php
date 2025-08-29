<?php
include "./dbConnection.php";
 $ID = $_GET["ID"];
 $sql = "DELETE FROM `customers` WHERE ID = $ID";
 $result = mysqli_query($connect, $sql);
 
 if ($result) {
     echo "<script>alert(' Deleted successfully.');</script>";
     echo "<script>window.location.href ='Customerlist.php'</script>";
 } else {
     echo "<script>alert('Something Went Wrong. Please try again.');</script>" .mysqli_error($connect);
 }




?>