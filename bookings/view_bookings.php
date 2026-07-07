<?php
include('../includes/auth.php');
include('../includes/db.php');

$sql = "SELECT bookings.*, guests.full_name, rooms.room_number 
        FROM bookings 
        Inner JOIN guests ON bookings.guest_id = guests.guest_id 
        Inner JOIN rooms ON bookings.room_id = rooms.room_id
        ORDER BY bookings.booking_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings</title>
    <link rel="stylesheet" href="../css/view_bookings.css">
</head>
<body>
    <div class="container">
        <h1>Booking Management</h1>
       
        <div class="buttons">
            <a href="add_booking.php" class="btn">Add Booking</a>
            <a href="../dashboard.php" class="btn"><- Back to Dashaboard</a>
        </div>
        <table>
            <tr>
                <th>Booking ID</th>
                <th>Guest Name</th>
                <th>Room Number</th>
                <th>Check-in Date</th>
                <th>Check-out Date</th>
                <th>Booking Date</th>
                <th>Actions</th>
            </tr>
            <?php 
                if (mysqli_num_rows($result) > 0) 
                    {
                    while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['booking_id']; ?></td>
              
                <td><?php echo $row['full_name']; ?></td>
              
                <td><?php echo $row['room_number']; ?></td>
              
                <td><?php echo $row['check_in']; ?></td>
              
                <td><?php echo $row['check_out']; ?></td>
              
                <td><?php echo $row['booking_date']; ?></td>
              
                <td>
                    <a href="edit_booking.php?id=<?php echo $row['booking_id']; ?>">Edit</a>
                    <a href="delete_booking.php?id=<?php echo $row['booking_id']; ?>"  
                            onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>
                </td>
            </tr>
            <?php
                    }
                }
                else
                    {
                        echo "<tr><td colspan='7'>No bookings found.</td></tr>";
                    }
            ?>
        </table>
    </div>
</body>
</html>