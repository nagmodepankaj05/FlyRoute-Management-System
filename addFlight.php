<?php
session_start();
include("config.php");

// Admin check
if(!isset($_SESSION['admin'])){
    header("Location: adminLogin.php");
    exit();
}

// INSERT FLIGHT
if(isset($_POST['addFlight'])){

    $airline = mysqli_real_escape_string($conn, $_POST['airline']);
    $source = mysqli_real_escape_string($conn, $_POST['source']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $price = $_POST['price'];

    // Insert query with time fields
    $query = "INSERT INTO flights 
    (airline, source, destination, departure_time, arrival_time, price)
    VALUES 
    ('$airline','$source','$destination','$departure_time','$arrival_time','$price')";

    mysqli_query($conn, $query);

    echo "<script>alert('Flight Added Successfully'); window.location='flightDetails.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Flight</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#0f2027;
    color:white;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#111;
    padding:15px 30px;
}

.logo{
    font-size:20px;
    font-weight:bold;
}

.menu{
    display:flex;
    gap:20px;
}

.menu a{
    color:white;
    text-decoration:none;
}

.logout a{
    color:white;
}

/* FORM */
.container{
    width:420px;
    margin:50px auto;
    background:#1c1c1c;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 20px rgba(0,0,0,0.4);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    outline:none;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:25px;
    background:linear-gradient(135deg,#ff9a00,#ff3c00);
    color:white;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    transform:scale(1.03);
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">✈ FlyRoute</div>

    <div class="menu">
        <a href="userDetails.php">Users</a>
        <a href="flightDetails.php">Flights</a>
        <a href="bookingDetails.php">Bookings</a>
    </div>

    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- FORM -->
<div class="container">
    <h2>Add New Flight</h2>

    <form method="POST">

        <input type="text" name="airline" placeholder="Airline Name" required>
        <input type="text" name="source" placeholder="Source (From)" required>
        <input type="text" name="destination" placeholder="Destination (To)" required>

        <!-- ✅ NEW TIME FIELDS -->
        <label>Departure Time</label>
        <input type="time" name="departure_time" required>

        <label>Arrival Time</label>
        <input type="time" name="arrival_time" required>

        <input type="number" name="price" placeholder="Ticket Price" required>

        <button type="submit" name="addFlight">Add Flight</button>

    </form>
</div>

</body>
</html>