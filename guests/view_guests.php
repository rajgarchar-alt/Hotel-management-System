<?php
include("../includes/auth.php");
include("../includes/db.php");

$sql = "SELECT * FROM `guests`";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Guests</title>
    <link rel="stylesheet" href="../css/view_guests.css">
</head>
<body>
    <div class="container">
        <h2>View Guests</h2>
        <div class="buttons">
            <a href="add_guest.php" class="btn">Add Guest</a>
            <a href="../dashboard.php" class="btn"><-Back to Dashboard</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                
                while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row["full_name"] . "</td>";
                        echo "<td>" . $row["gender"] . "</td>";
                        echo "<td>" . $row["phone"] . "</td>";
                        echo "<td>" . $row["email"] . "</td>";
                        echo "<td>" . $row["address"] . "</td>";
                       
                        echo "<td><a href='edit_guest.php?id=" . $row["guest_id"] . "'>Edit</a>"; 
                        echo" <a href='delete_guest.php?id=" . $row["guest_id"] . "' 
                                onclick='return confirm('Are you sure you want to delete this guest?');'>Delete</a></td>";

                        echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>