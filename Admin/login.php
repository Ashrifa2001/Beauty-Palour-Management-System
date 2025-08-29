<?php
include 'dbConnection.php';
if(isset($_POST['username'])&& isset($_POST['password']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM  admin_details";
    $result = mysqli_query($connect,$sql);
    $row = mysqli_fetch_assoc($result);

    if($row['UserName']==$username && $row['password']==$password)
    {
        header("location:dashboard.php");
    }
    else
    {
       echo '<script>alert("Username and Password invalid");</script>';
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
                <h2>Welcome back</h2>
                <p>The faster you fill up, the more prettier you will be..</p>
                <form method="post" id="sign-in-form">
                    <div class="form-control">
                        <label for="user-id">User ID</label>
                        <input type="user-id" id="user-id" name="username" placeholder="Enter your user ID">
                    </div>
                    <div class="form-control">
                        <label for="password">password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password">
                    </div>
        
                    <div class="ex-options">
                        <div class="save-cred">
                           <a href="../index.php">Back to Home </a>   
                        </div>   
                    <div>
                           <a href="forgotpassword.php">forgot password </a>  
</div>    
                         
                        
                    </div>
                    <button type="submit" id="signin-btn">Sign in</button>
                    
                        
            </div>
        </div>
        <div class="col-2">
            
        </div>
    </div>
</body>

</html>