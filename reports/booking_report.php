<?php
include("../includes/auth.php");
include("../includes/db.php");

$total_rooms = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) AS total FROM rooms"))['total'];

$available_rooms = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) AS total FROM rooms WHERE status = 'Available'"))['total'];

$occupied_rooms = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) AS total FROM rooms WHERE status = 'Occupied'"))['total'];

$total_guests = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) AS total FROM guests"))['total'];

$total_Bookings = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) AS total FROM bookings"))['total'];

$revenue = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT SUM(DATEDIFF(check_out, check_in)*rooms.price) AS total
                FROM bookings
                Inner JOIN rooms ON bookings.room_id = rooms.room_id"));

$total_revenue = $revenue['total'] ;

if($total_revenue === null){
    $total_revenue = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Report</title>
    <link rel="stylesheet" href="../css/booking_report.css" />
</head>
<body>
    <div class="container">
        <h2>Hotel Management System</h2>
        <table>
            <tr>
                <th>Report</th>
                <th>Value</th>
            </tr>
            <tr>
                <td>Total Rooms</td>
                <td><?php echo $total_rooms; ?></td>
            </tr>
            <tr>
                <td>Available Rooms</td>
                <td><?php echo $available_rooms; ?></td>
            </tr>
            <tr>
                <td>Occupied Rooms</td>
                <td><?php echo $occupied_rooms; ?></td>
            </tr>
            <tr>
                <td>Total Guests</td>
                <td><?php echo $total_guests; ?></td>
            </tr>
            <tr>
                <td>Total Bookings</td>
                <td><?php echo $total_Bookings; ?></td>
            </tr>
            <tr>
                <td>Total Revenue</td>
                <td><?php echo $total_revenue; ?></td>
            </tr>
        </table>
        
        <br>
            <button onclick="window.print()">Print Report</button>
        
        <br>
        <a href="../dashboard.php"><-Back to Dashboard</a>
    </div>
</body>
</html>