<?php
session_start();
include("includes/db.php");//connection check

// if(!isset($_SESSION['username']))//check session is set or not
//     {
//         die("session not found");//if session not found then print message
//         // header("Location: dashboard.php");//goto the dashboard
//         // exit();//exit from login
//     }

$error="";//declare variable


if(isset($_POST['login']))//submit detail after code execute
    {
        $username = mysqli_real_escape_string($conn, $_POST['uname']);//get uername
        $password=$_POST['psw'];//get password

    
        $sql="SELECT * FROM `user` WHERE username='$username' ";// select query to fetch data
        $result = mysqli_query($conn,$sql);   //execute query to get data

        if(mysqli_num_rows($result) == 1)//check query result if username matched return 1 so code to be execute
            {
                $user=mysqli_fetch_assoc($result);//$user store a data of a table user
                        
                    // echo "<pre>";
                    // print_r($user);//print user data
                    // echo "</pre>";

                    // var_dump(password_verify($password, $user['password']));
                    // exit();

                if(password_verify($password, $user['password']))//check password is correct or not
                    {
                        $_SESSION['username'] = $user['username'];//store username in session
                        // echo "Session Created Successfully!";//print message
                        // echo "<br>";
                        // echo $_SESSION['username'];//print session username
                        // echo "<br>";
                        header("Location: dashboard.php");//goto the dashboard
                        exit();//exit from login
                    }
                else //execute if password did not match
                   {
                        $error="Invalid Password"; //print error message
                   }
            }
        else // execute if username did not match
            {
                $error="Invalid Username";  //print error message
            }

    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"  href="css/login.css"/>
    <title>Login</title>
</head>
<body>
    <div class="login-content">
        <div class="login-box">
            <h2>Hotel Management System</h2>
            <p>Staff Login</p>

<!--   
<?php
    if($error!="")//check error variable is empty or not
        {
            echo "<p style='color:red; text-align:center;'>$error</p>";//print error message
        }
?>  
 -->
            <form method="POST">
                <input type="text" name="uname" placeholder="Enter Username" required />
                
                <input type="password" name="psw" placeholder="Enter Password" required />
                
                <button type="submit" name="login">
                    Login
                </button>

            </form>      
            <br>
            <a href="index.html" class="back-btn"><- Back to Home</a>
        </div>  
    </div>
    
</body>
</html>