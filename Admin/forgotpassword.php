<?php
 include "./dbConnection.php";
if(isset($_POST['submit']))
{
  $password =( $_POST['Newpassword']);
  $cpassword =( $_POST['Confirmpassword']);
        if($password==$cpassword){ 

        $contactno=$_POST['phoneNumber'];
        $email=$_POST['adEmail'];
        $password=$_POST['Newpassword'];
            $query=mysqli_query($connect,"select ID from admin_details where  adEmail='$email' and phoneNumber='$contactno' ");
            
        $ret=mysqli_num_rows($query);
                    if($ret>0){
                        $_SESSION['phoneNumber']=$contactno;
                        $_SESSION['adEmail']=$email;
                        $query1=mysqli_query($connect,"update admin_details set password='$password'  where  adEmail='$email' && phoneNumber='$contactno' ");
                        if($query1)
                            {
                            echo "<script>alert('Password successfully changed');</script>";
                            echo "<script>window.location.href ='login.php'</script>";
                            }
                    
                    }
                    else{
                    
                        echo "<script>alert('Invalid Details. Please try again.');</script>";
                        
                    }

        }else
        {
        echo "<script>alert('Re-check password. Please try again.');</script>";
        
        }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPMS || Login Page</title>
    
    <link rel="stylesheet" href="./CSS/style.css">
</head>

<body>
    <div class="container">
        <div class="col-1">
            <a href="../index.php" class="logo">beauty parlour management system</a>
            <div class="form-card">
               <h2 align="center"> Forgot page</h2> 
</br>
                <h4> <i> Welcome back to BPMS AdminPanel..!</i> </h4>
                <form method="post" id="sign-in-form">
                    <div class="form-control">
                        <label for="user-email">Email</label>
                        <input type="email" name="adEmail" id="user-email" placeholder="Enter your Email" required>
                    </div>
                   
                    <div class="form-control">
                        <label for="tel">Phone Number</label>
                        <input type="tel" name="phoneNumber" id="user-num"pattern="[0-9]{10}" placeholder="Enter your Phone Number" required>
                    </div>
                    <div class="form-control">
                        <label for="Newpassword">New Password</label>
                        <input type="password" name="Newpassword" id="Newpassword" placeholder="Enter your New Password"required>
                    </div>
                    <div class="form-control">
                        <label for="Confirmpassword">Confirm password</label>
                        <input type="password" name="Confirmpassword" id="Confirmpassword" placeholder="Enter your Confirm password"required>
                    </div>
        
                    <div class="ex-options">
                        <div >
                           <a href="../index.php" ><u>Back to Home</u> </a>  
                           
                        </div> 
                        <div>
                           <a href="login.php"><u><center>Already have an account</center></u> </a>  
                        </div> 
                    </div>  
                       </br>
                       <button type="submit" id="submit-btn"name="submit">Reset</button>
                        </br>
                             
                    </div>
                </div>
                <div class="col-2">
                    
        </div>
    </div>
</body>

</html>