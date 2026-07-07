<!-- This file wll be add room to the database -->

<?php
include("../includes/auth.php");
include("../includes/db.php");

$message="";

if(isset($_POST['add_room'])){
    $room_number=$_POST['room_num'];
    $room_type=$_POST['room_type'];
    $price=$_POST['price'];
    $status=$_POST['status'];

    $sql="INSERT INTO `rooms`(`room_number`, `room_type`, `price`, `status`)
                 VALUES ('$room_number','$room_type','$price','$status')";

    if(mysqli_query($conn,$sql))
    {
        $message="Room Added Successfully!";
    }
    else
    {
        $message="Error adding room!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Room</title>
    <link rel="stylesheet" href="../css/add_room.css">
</head>
<body>
    <div class="container">

        <h2>Add New Room</h2>

        <?php
            if($message!="")
            {
                echo "<p class='message'>$message</p>";
            }
        ?>

            <form method="POST">
                    <label>Room Number</label>
                    <input type="text" name="room_num" required>

                    <label>Room Type</label>
                        <select name="room_type" required>
                             <option value="">Select Room Type</option>
                             <option>Single</option>
                             <option>Double</option>
                             <option>Delux</option>
                             <option>Suite</option>
                        </select>

                    <label>Price</label>
                    <input type="number" name="price" required>

                    <label>Status</label>
                        <select name="status">
                            <option>Available</option>
                            <option>Occupied</option>
                        </select>

                    <button type="submit" name="add_room">
                        Add Room
                    </button>
                    
            </form>
            <br>
                <a href="../dashboard.php"><-Bact to Dashaboard</a>
    </div>
</body>
</html>