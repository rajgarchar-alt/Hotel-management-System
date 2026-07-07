<?php
// session_start();
include("includes/auth_root.php");
include("includes/db.php");


$total_rooms = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) AS total FROM rooms"))['total'];

$available_rooms = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) AS total FROM rooms WHERE status = 'Available'"))['total'];

$occupied_rooms = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) AS total FROM rooms WHERE status = 'Occupied'"))['total'];

$total_guests = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) AS total FROM guests"))['total'];

$total_Bookings = mysqli_fetch_assoc(mysqli_query($conn, 
                "SELECT COUNT(*) AS total FROM bookings"))['total'];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashaboard | Hotel Management System</title>

    <link rel="stylesheet" href="./css/dashaboard.css" />
</head>
<body>
    
    <!-- sidebar -->

    <div class="sidebar">
        <h2>Hotel Management System</h2>

        <a href="dashboard.php">Dashboard</a>
        <a href="rooms/view_rooms.php">Rooms</a>
        <a href="guests/view_guests.php">Guests</a>
        <a href="bookings/view_bookings.php">Bookings</a>
        <a href="billing/invoice.php">Billing</a>
        <a href="reports/booking_report.php">Reports</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- Main Content -->

        <div class="main-content">
            <div class="header">
                <h1>Dashboard</h1>

                <p>
                    Welcome,
                    <?php echo $_SESSION['username']; ?>
                </p>
            </div>

            <div class="cards">

                <div class="card">
                    <h3>Total Rooms</h3>
                    <h2><?php echo $total_rooms; ?></h2>
                </div>

               <div class="card">
                    <h3>Available Rooms</h3>
                    <h2><?php echo $available_rooms; ?></h2>
                </div>

                <div class="card">
                    <h3>Occupied Rooms</h3>
                    <h2><?php echo $occupied_rooms; ?></h2>
                </div>

                <div class="card">
                    <h3>Total Guests</h3>
                    <h2><?php echo $total_guests; ?></h2>
                </div>

                <div class="card">
                    <h3>Total Bookings</h3>
                    <h2><?php echo $total_Bookings; ?></h2>
                </div>

            </div>
        </div>
</body>
</html>