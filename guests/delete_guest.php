<?php
include("../includes/auth.php");
include("../includes/db.php");
if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $sql = "DELETE FROM `guests` WHERE `guest_id`=$id";
     
    if(mysqli_query($conn,$sql))
    {
        echo "<script> alert('Guest Deleted Successfully!'); </script>";
        echo "<script>window.location='view_guests.php';</script>";
    }
    else
    {
        echo "<script> alert('Delete Failed!'); </script>";
    }
}
else
{
    header("Location:view_guests.php");
    exit();
}
?>