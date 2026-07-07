<?php
include("../includes/auth.php");
include("../includes/db.php");

$message = "";
// echo "Page loaded successfully.";

if (isset($_POST["Add_Guest"])) 
{
    // echo "Form submitted successfully.";
    $name = $_POST["name"];
    $gender = $_POST["gender"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $id_proof = $_POST["id_proof"];

    $sql = "INSERT INTO `guests`(`full_name`, `gender`, `phone`, `email`, `address`, `id_proof`)
                 VALUES ('$name', '$gender', '$phone', '$email', '$address', '$id_proof')";

     
    if (mysqli_query($conn, $sql))
    {
        $message = "Guest added successfully.";

    } 
    else
    {
        $message = "Failed to add guest.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Guest</title>
    <link rel="stylesheet" href="../css/add_guest.css">
</head>
<body>
    <div class="container">
        
        <h2>Add New Guest</h2>
        <?php
        if (!empty($message)) {
                echo "<p class='message'>$message</p>";
            }
        ?>
            <form method="post">
                <label>Full Name:</label>
                <input type="text" name="name" required>
            
                <label>Gender:</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            
                <label>Email id:</label>
                <input type="email" name="email" required>
            
                <label>Phone no:</label>
                <input type="text" name="phone" required>

                <label>Address:</label>
                <textarea name="address" required></textarea>
            
                <label>Id-Proof:</label>
                <input type="text" name="id_proof" placeholder="Adhaar / Passport / Driving Licence" required>

                <button type="submit" name="Add_Guest">Add Guest</button>
            </form>
            <br><a href="view_guests.php">View Guests</a>
    </div>
</body>
</html>