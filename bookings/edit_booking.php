<?php
include('../includes/auth.php');
include("../includes/db.php");

if(!isset($_GET['id']))
{
    header("Location: view_bookings.php");
    exit();
}
$id = $_GET['id'];

$sql = "SELECT * FROM bookings WHERE booking_id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$old_room_id = $row['room_id'];

if(isset($_POST['update_booking']))
{
    $guest_id = $_POST['guest_id'];
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    $sql_update = "UPDATE bookings 
                   SET guest_id='$guest_id', room_id='$room_id', check_in='$check_in', check_out='$check_out' 
                   WHERE booking_id='$id'";

    if(mysqli_query($conn, $sql_update))
    {
        // Update room status if the room has changed
        if($old_room_id != $room_id)
        {
            // Set old room to available
            mysqli_query($conn, "UPDATE rooms SET status='Available' WHERE room_id='$old_room_id'");
            // Set new room to occupied
            mysqli_query($conn, "UPDATE rooms SET status='Occupied' WHERE room_id='$room_id'");
        }
        echo "<script>alert('Booking updated successfully!'); 
            window.location.href='view_bookings.php';</script>";
    }
    else
    {
        echo "<script>alert('Error updating booking');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking</title>
    <link rel="stylesheet" href="../css/edit_booking.css">
</head>
<body>
    <div class="container">
        <h2>Edit Booking</h2>
        <form method="post">
            <label>Select Guest:</label>
            <select name="guest_id" required>
                <option value="">-- Select Guest --</option>
                <?php
                    $guest =mysqli_query($conn, "SELECT * FROM guests");
                    while($g = mysqli_fetch_assoc($guest)) 
                        {
                ?>
                    <option value="<?php echo $g['guest_id']; ?>" <?php if($g['guest_id'] == $row['guest_id']) echo "selected"; ?>>
                        <?php echo $g['full_name']; ?></option>
                <?php
                        }
                ?>
            </select>

            <label>Select Room:</label>
            <select name="room_id" required>
                <option value="">-- Select Room --</option>
                <?php
                    $room =mysqli_query($conn, "SELECT * FROM rooms WHERE status='Available' OR room_id='$old_room_id'");
                    while($r = mysqli_fetch_assoc($room)) 
                        {               
                ?>
                    <option value="<?php echo $r['room_id']; ?>"
                             <?php if($r['room_id'] == $row['room_id']) echo "selected"; ?>>
                            
                            Room no :: <?php echo $r['room_number']; ?>
                                    (<?php echo $r['room_type']; ?> || <?php echo $r['status']; ?>)
                            Price : <?php echo $r['price']; ?></option>
                <?php
                        }
                ?>
            </select>

            <label>Check-in Date:</label>
            <input type="date" name="check_in" value="<?php echo $row['check_in']; ?>" required>

            <label>Check-out Date:</label>
            <input type="date" name="check_out" value="<?php echo $row['check_out']; ?>" required>

            <button type="submit" name="update_booking">Update Booking</button>
        </form>

        <br>
        <a href="view_bookings.php" class="back-link">Back to Bookings List</a>
    </div>    
</body>
</html>