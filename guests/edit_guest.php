<?php
include("../includes/auth.php");
include("../includes/db.php");
if(!isset($_GET['id']))
{
    header("Location:view_rooms.php");
    exit();
}
$id = $_GET['id'];

$sql ="SELECT * FROM `guests` WHERE `guest_id`=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST["Update_Guest"])) 
{
    $name = $_POST["name"];
    $gender = $_POST["gender"];
    $email = $_POST["email"]; 
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $id_proof = $_POST["id_proof"];
    
    $sql = "UPDATE `guests` 
            SET `full_name`='$name',`gender`='$gender',`phone`='$phone',
                `email`='$email',`address`='$address',`id_proof`='$id_proof' 
                WHERE `guest_id`=$id";
    if(mysqli_query($conn, $sql))
    {
        echo "<script> alert('Guest Updated Successfully!'); </script>";
        echo "<script>window.location='view_guests.php';</script>";
    }
    else
    {
        echo "<script> alert('Update Failed!'); </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Guest</title>
    <link rel="stylesheet" href="../css/edit_guest.css">
</head>
<body>
    <div class="container">
        
        <h2>Edit Guest</h2>
        <form method="post">
            <label>Full Name:</label>
            <input type="text" name="name" value="<?php echo $row['full_name']; ?>" required>
           
            <label>Gender:</label>
            <select name="gender" required>
               <option value="Male" <?php if($row['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if($row['gender'] == 'Female') echo 'selected'; ?>>Female</option>
            </select>

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
           
            <label>Phone:</label>
            <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>
           
            <label>Address:</label>
            <input type="text" name="address" value="<?php echo $row['address']; ?>" required>
           
            <label>ID Proof:</label>
            <input type="text" name="id_proof" value="<?php echo $row['id_proof']; ?>" required>
           
            <button type="submit" name="Update_Guest">Update Guest</button>
        </form>

        <br>
        <a href="view_guests.php"><-Back to View Guests</a>
    </div>
</body>
</html>