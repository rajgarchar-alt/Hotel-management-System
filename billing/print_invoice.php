<?php
include("../includes/auth.php");
include("../includes/db.php");

if(!isset($_GET['booking_id']))
{
    header("Location: invoice.php");
    exit();
}
$booking_id = $_GET['booking_id'];

$query = "SELECT bookings.*, guests.full_name,
          rooms.room_number,
          rooms.room_type,
          rooms.price
          FROM bookings 
          INNER JOIN guests ON bookings.guest_id = guests.guest_id 
          INNER JOIN rooms ON bookings.room_id = rooms.room_id 
          WHERE bookings.booking_id = $booking_id";

$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$check_in = new DateTime($row['check_in']);
$check_out = new DateTime($row['check_out']);

$days = $check_in->diff($check_out)->days;

if($days == 0) {
    $days = 1; // Minimum of 1 day charge
}

$total_amount = $days * $row['price'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <link rel="stylesheet" href="../css/print_invoice.css">
</head>
<body>
    <div class="invoice">
        <h1>Hotel Management System</h1>

        <h2>Invoice</h2>
        <hr>
 
           <p><strong>Invoice no :</strong><?php echo $row['booking_id']; ?></p>

           <p><strong>Guest Name :</strong><?php echo $row['full_name']; ?></p>

           <p><strong>Room Number :</strong><?php echo $row['room_number']; ?></p>
           
           <p><strong>Room Type :</strong><?php echo $row['room_type']; ?></p>
           
           <p><strong>Check-in Date :</strong><?php echo $row['check_in']; ?></p>
           
           <p><strong>Check-out Date :</strong><?php echo $row['check_out']; ?></p>
           
           <p><strong>Total Days :</strong><?php echo $days; ?></p>

           <p><strong>Price per Night :</strong><?php echo $row['price']; ?></p>
           <hr>
           
           <p><strong>Total Amount :</strong><?php echo $total_amount; ?></p>

           <button onclick="window.print()">Print Invoice</button>
           <br><br>
           <a href="invoice.php"><-Back to Billing</a>
    </div>
</body>
</html>