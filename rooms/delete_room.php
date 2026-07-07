<?php
include("../includes/auth.php");
include("../includes/db.php");
if(!isset($_GET['id']))
{
    header("Location:view_rooms.php");
    exit();
}
$id = $_GET['id'];

$sql = "DELETE FROM `rooms` WHERE `room_id`=$id";
 
if(mysqli_query($conn,$sql))
{
    echo "<script> alert('Room Deleted Successfully!'); </script>";
    echo "<script>window.location='view_rooms.php';</script>";
}
else
{
    echo "<script> alert('Delete Failled!'); </script>";
}
?>