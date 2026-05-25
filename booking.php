<?php
session_start();
include("config.php");

// Check login
if(!isset($_SESSION['user'])){
    header("Location: loginPage.php");
    exit();
}

// Get user data safely
$name = $_SESSION['user'];
$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE name='".mysqli_real_escape_string($conn,$name)."'");
$user = mysqli_fetch_assoc($userQuery);

// Get flight id safely
if(!isset($_GET['flight_id'])){
    echo "Invalid Request";
    exit();
}

$flight_id = mysqli_real_escape_string($conn, $_GET['flight_id']);
$flightQuery = mysqli_query($conn, "SELECT * FROM flights WHERE id='$flight_id'");
$flight = mysqli_fetch_assoc($flightQuery);

// Booking Logic
if(isset($_POST['book'])){

    $seats = intval($_POST['seats']);
    $travel_date = $_POST['travel_date'];
    $total_price = $seats * $flight['price'];

    // Insert booking
    mysqli_query($conn, "INSERT INTO bookings 
    (user_name, flight_id, source, destination, seats, total_price, travel_date) 
    VALUES (
        '".mysqli_real_escape_string($conn,$name)."',
        '$flight_id',
        '{$flight['source']}',
        '{$flight['destination']}',
        '$seats',
        '$total_price',
        '$travel_date'
    )");

    $booking_id = mysqli_insert_id($conn);

    // Insert main user as Passenger 1
    mysqli_query($conn, "INSERT INTO passengers 
    (booking_id, name, email, phone)
    VALUES (
        '$booking_id',
        '{$user['name']}',
        '{$user['email']}',
        '{$user['phone']}'
    )");

    // Insert additional passengers
    if(isset($_POST['pname'])){
        foreach($_POST['pname'] as $key => $pname){

            $pname = mysqli_real_escape_string($conn, $pname);
            $pemail = mysqli_real_escape_string($conn, $_POST['pemail'][$key]);
            $pphone = mysqli_real_escape_string($conn, $_POST['pphone'][$key]);

            mysqli_query($conn, "INSERT INTO passengers 
            (booking_id, name, email, phone)
            VALUES (
                '$booking_id',
                '$pname',
                '$pemail',
                '$pphone'
            )");
        }
    }

    // ✅ REDIRECT TO TICKET PAGE
    header("Location: ticket.php?booking_id=".$booking_id);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Flight</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* Background */
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Container */
.container{
    width:420px;
    padding:30px;
    border-radius:18px;
    background:#ffffff;
    box-shadow:0 20px 60px rgba(0,0,0,0.3);
}

/* Flight */
.flight-box{
    background:#f5f7fa;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

/* Inputs */
input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border-radius:10px;
    border:1px solid #ddd;
}

input:focus{
    border-color:#ff6a00;
}

/* Button */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background: linear-gradient(135deg,#ff9a00,#ff3c00);
    color:white;
    cursor:pointer;
    font-weight:bold;
}

/* Passenger */
.passenger{
    background:#f9f9f9;
    padding:10px;
    margin-top:10px;
    border-radius:10px;
}

label{
    font-weight:600;
}

</style>

<script>
function generatePassengers(){

    let seats = document.getElementById("seats").value;
    let container = document.getElementById("passengerFields");

    container.innerHTML = "";

    // Generate from passenger 2
    for(let i=2; i<=seats; i++){

        container.innerHTML += `
        <div class="passenger">
            <h4>Passenger ${i}</h4>
            <input type="text" name="pname[]" placeholder="Full Name" required>
            <input type="email" name="pemail[]" placeholder="Email" required>
            <input type="text" name="pphone[]" placeholder="Phone" required>
        </div>
        `;
    }
}
</script>

</head>

<body>

<div class="container">

<h2>✈ Book Flight</h2>

<div class="flight-box">
    <b><?php echo $flight['airline']; ?></b><br>
    <?php echo $flight['source']." → ".$flight['destination']; ?><br>
    ₹<?php echo $flight['price']; ?>
</div>

<form method="POST">

<label>Your Details</label>

<input type="text" value="<?php echo $user['name']; ?>" readonly>
<input type="email" value="<?php echo $user['email']; ?>" readonly>
<input type="text" value="<?php echo $user['phone']; ?>" readonly>

<label>Travel Date</label>
<input type="date" name="travel_date" min="<?php echo date('Y-m-d'); ?>" required>

<label>Select Seats</label>
<input type="number" id="seats" name="seats" min="1" value="1" onchange="generatePassengers()" required>

<div id="passengerFields"></div>

<button type="submit" name="book">Confirm Booking</button>

</form>

</div>

</body>
</html>