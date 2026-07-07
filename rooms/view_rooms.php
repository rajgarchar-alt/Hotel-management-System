<!-- View all Rooms Details -->
<?php
include("../includes/auth.php");
include("../includes/db.php");

$sql = "SELECT * FROM `rooms`";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Room</title>

    <link rel="stylesheet" href="../css/view_rooms.css">
</head>
<body>
    <div class="container">
        <h2>Room management</h2>

        <div class="buttons">
            <a href="add_room.php" class="btn">+Add New Room</a>
            <a href="../dashboard.php" class="btn"><- Dashaboard</a>
        </div>

        <table>

            <tr>
                <th>ID</th>
                <th>Room Number</th>
                <th>Room Type</th>
                <th>Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            while($row=mysqli_fetch_assoc($result))
                {            
            ?>
                <tr>
                    <td><?php echo $row['room_id']; ?></td>
                    <td><?php echo $row['room_number']; ?></td>
                    <td><?php echo $row['room_type']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['status']; ?></td>

                    <td>
                        <a href="edit_room.php?id=<?php echo $row['room_id']; ?>">Edit</a>
                        |
                        <a href="delete_room.php?id=<?php echo $row['room_id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this room?');">
                        
                           Delete
                        
                        </a>

                    </td>
                </tr>
            <?php
                }
            ?>

        </table>
    </div>
    
</body>
</html>