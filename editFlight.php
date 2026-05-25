<?php
session_start();
include("config.php");

// Admin check
if(!isset($_SESSION['admin'])){
    header("Location: adminLogin.php");
    exit();
}

// Get flight ID
if(!isset($_GET['id'])){
    header("Location: flightDetails.php");
    exit();
}

$id = $_GET['id'];

// Fetch flight data
$flightQuery = mysqli_query($conn, "SELECT * FROM flights WHERE id='$id'");
$flight = mysqli_fetch_assoc($flightQuery);

// If flight not found
if(!$flight){
    echo "<script>alert('Flight not found'); window.location='flightDetails.php';</script>";
    exit();
}

// UPDATE FLIGHT
if(isset($_POST['updateFlight'])){

    $airline = mysqli_real_escape_string($conn, $_POST['airline']);
    $source = mysqli_real_escape_string($conn, $_POST['source']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $price = $_POST['price'];

    $update = "UPDATE flights SET 
        airline='$airline',
        source='$source',
        destination='$destination',
        departure_time='$departure_time',
        arrival_time='$arrival_time',
        price='$price'
        WHERE id='$id'";

    mysqli_query($conn, $update);

    echo "<script>alert('Flight Updated Successfully'); window.location='flightDetails.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Flight</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#0f2027;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    color:white;
}

.container{
    width:420px;
    background:#1c1c1c;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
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
    background:linear-gradient(135deg,#00c853,#009624);
    color:white;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    transform:scale(1.03);
}

label{
    font-size:14px;
    margin-top:5px;
    display:block;
    color:#ccc;
}
</style>
</head>

<body>

<div class="container">

<h2>✏ Edit Flight</h2>

<form method="POST">

    <label>Airline</label>
    <input type="text" name="airline" value="<?php echo $flight['airline']; ?>" required>

    <label>Source</label>
    <input type="text" name="source" value="<?php echo $flight['source']; ?>" required>

    <label>Destination</label>
    <input type="text" name="destination" value="<?php echo $flight['destination']; ?>" required>

    <label>Departure Time</label>
    <input type="time" name="departure_time" value="<?php echo $flight['departure_time']; ?>" required>

    <label>Arrival Time</label>
    <input type="time" name="arrival_time" value="<?php echo $flight['arrival_time']; ?>" required>

    <label>Price</label>
    <input type="number" name="price" value="<?php echo $flight['price']; ?>" required>

    <button type="submit" name="updateFlight">Update Flight</button>

</form>

</div>

</body>
</html>