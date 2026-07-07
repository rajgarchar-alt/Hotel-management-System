<?php
// Add booking logic here
include('../includes/auth.php');
include('../includes/db.php');

$message = '';

if (isset($_POST['Add_Booking']))
{
    $guest_id = $_POST['guest_id'];
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    // Insert booking into the database
    $query = "INSERT INTO bookings (guest_id, room_id, check_in, check_out) 
                VALUES ('$guest_id', '$room_id', '$check_in', '$check_out')";
    
    if (mysqli_query($conn, $query)) 
    {
        $update="UPDATE rooms 
            SET status='Occupied' 
            WHERE room_id='$room_id'";
        
        mysqli_query($conn, $update);
        
        $message = "Booking added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Booking</title>
    <link rel="stylesheet" href="../css/add_booking.css">
</head>
<body>
    <div class="container">
        <h2>Add Booking</h2>
        <?php if (!empty($message)) : ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Select Guest:</label>
            <select name="guest_id" required>
                <option value="">-- Select Guest --</option>
                <?php
                    $guest =mysqli_query($conn, "SELECT * FROM guests");
                    while($g = mysqli_fetch_assoc($guest)) 
                        {
                ?>
                    <option value="<?php echo $g['guest_id']; ?>">
                        <?php echo $g['full_name']; ?></option>
                <?php
                        }
                ?>
            </select>

            <label>Select Room:</label>
            <select name="room_id" required>
                <option value="">-- Select Room --</option>
                <?php
                    $room =mysqli_query($conn, "SELECT * FROM rooms");
                    while($r = mysqli_fetch_assoc($room)) 
                        {               
                ?>
                    <option value="<?php echo $r['room_id']; ?>">
                        Room no :: <?php echo $r['room_number']; ?>
                         (<?php echo $r['room_type']; ?> || <?php echo $r['status']; ?>)
                          Price : <?php echo $r['price']; ?></option>
                <?php
                        }
                ?>
            </select>

            <label>Check-in Date:</label>
            <input type="date" name="check_in" required>

            <label>Check-out Date:</label>
            <input type="date" name="check_out" required>

            <button type="submit" name="Add_Booking">Book Room</button>
        </form>
        <br>
        <a href="view_bookings.php"><-View All Bookings</a>
    </div>
    
</body>
</html>