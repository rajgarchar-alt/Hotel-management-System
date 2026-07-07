<?php
include("../includes/auth.php");
include("../includes/db.php");

if(!isset($_GET['id']))
    {
        header("Location:view_rooms.php");
        exit();
    }
$id = $_GET['id'];

$sql = "SELECT * FROM `rooms` WHERE `room_id`=$id";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update_room']))
{
    $room_number = $_POST['room_number'];
    $room_type = $_POST['room_type'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $update = "UPDATE `rooms` 
        SET `room_number` = '$room_number',
            `room_type` = '$room_type',
            `price` = '$price',
            `status` = '$status' 
        WHERE `room_id`=$id";

    if(mysqli_query($conn,$update))
    {
        echo "<script> alert('Room Updated Successfully!'); </script>";
        echo "<script>window.location='view_rooms.php';</script>";
    }
    else
    {
        echo "<script> alert('Update Failled!'); </script>";
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Room</title>
    <link rel="stylesheet" href="../css/edit_room.css">
</head>
<body>
    <div class="container">
        <h2>Edit Room</h2>
        <form method="POST">
            <label>Room Number</label>
            <input type="text" 
            name="room_number"
            value="<?php echo $row['room_number']; ?>" 
            required>

            <label>Room Type</label>

            <select name="room_type" required>

                <option value="single"
                    <?php if($row['room_type']=="Single")echo "selected"; ?>>
                    Single</option>

                 <option value="Double"
                    <?php if($row['room_type']=="Double")echo "selected"; ?>>
                    Double</option>

                 <option value="Delux"
                    <?php if($row['room_type']=="Delux")echo "selected"; ?>>
                    Delux</option>

                 <option value="Suite"
                    <?php if($row['room_type']=="Suite")echo "selected"; ?>>
                    Suite</option>

            </select>

            <label>Price</label>
                <input type="number"
                    name="price"
                    value="<?php echo $row['price']; ?>" required>

            <label>Status</label>
            <select name="status">

                <option value="Available"
                    <?php if($row['status']=="Available")echo "selected"; ?>>
                    Available</option>
                
                <option value="Occupied"
                    <?php if($row['status']=="Occupied")echo "selected"; ?>>
                    Occupied</option>

            </select>

            <button type="submit" name="update_room">
                Update Room
            </button>

        </form>
        <br>
            <a href="view_rooms.php"><-Back to Room List</a>
    </div>
</body>
</html>