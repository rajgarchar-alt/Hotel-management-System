<!-- connection check -->
<?php
    $conn = mysqli_connect("localhost","root","","hotel_db");
    if($conn)
        {
            //echo "Connection Successfully!";
        }
    else{
            die("Database Connection Failed!");
        }
?>