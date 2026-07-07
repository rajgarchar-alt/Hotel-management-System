<?php
include("../includes/auth.php");
include("../includes/db.php");


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing</title>
    <link rel="stylesheet" href="../css/invoice.css">
</head>
<body>
    <div class="container">
        <h2>Generate Invoice</h2>

        <form action="print_invoice.php" method="GET">
            <label>Select Booking:</label>
            <select name="booking_id" required>
                <option value="">-- Choose a booking --</option>
                <?php
                    $query = mysqli_query($conn, 
                    "SELECT bookings.booking_id,
                    guests.full_name,
                    rooms.room_number
                     FROM bookings
                     Inner JOIN guests ON bookings.guest_id = guests.guest_id
                     Inner JOIN rooms ON bookings.room_id = rooms.room_id");
                    
                    while ($row = mysqli_fetch_assoc($query)) 
                        {                     
                ?>
                    <option value="<?php echo $row['booking_id']; ?>">
                        Booking ID: <?php echo $row['booking_id']; ?> - Guest: <?php echo $row['full_name']; ?> - Room: <?php echo $row['room_number']; ?>
                    </option>
                <?php
                    }
                ?>
            </select>
                 <button type="submit">Generate Invoice</button>
        </form>
         <br><br>
         <a href="../dashboard.php"><-Back to Dashboard</a>
    </div>
</body>
</html>