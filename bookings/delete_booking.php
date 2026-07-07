<?php
include('../includes/auth.php');
include("../includes/db.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $sql = "SELECT room_id FROM bookings WHERE booking_id='$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row)
    {
        $room_id = $row['room_id'];

        // Delete the booking
        $delete_sql = "DELETE FROM bookings WHERE booking_id='$id'";

        if(mysqli_query($conn, $delete_sql))
        {
            // Update the room status to 'Available'
            $update_sql = "UPDATE rooms SET status='Available' WHERE room_id='$room_id'";
            mysqli_query($conn, $update_sql);

            echo "<script>alert('Booking deleted successfully!');</script>";
        }
        else
        {
            echo "<script>alert('Error deleting booking');</script>";
        }
    }
}

echo "<script>window.location.href='view_bookings.php';</script>";
exit();

?>