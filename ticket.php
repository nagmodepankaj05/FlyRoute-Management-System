<?php
include("config.php");

// Get booking id
$booking_id = $_GET['booking_id'];

// Fetch booking
$bookingQuery = mysqli_query($conn, "SELECT * FROM bookings WHERE id='$booking_id'");
$booking = mysqli_fetch_assoc($bookingQuery);

// Fetch passengers
$passengers = mysqli_query($conn, "SELECT * FROM passengers WHERE booking_id='$booking_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Flight Ticket</title>

<style>

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background: linear-gradient(135deg,#141e30,#243b55);
    color:#333;
}

/* Ticket Container */
.ticket{
    width:700px;
    margin:50px auto;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 20px 50px rgba(0,0,0,0.4);
}

/* Header */
.header{
    background:linear-gradient(135deg,#ff8c00,#ff3c00);
    color:white;
    padding:20px;
    text-align:center;
    font-size:24px;
}

/* Content */
.content{
    padding:20px;
}

/* Row */
.row{
    display:flex;
    justify-content:space-between;
    margin:10px 0;
}

/* Section */
.section{
    margin-top:20px;
}

/* Passenger Box */
.passenger{
    background:#f4f4f4;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
}

/* Button */
.btn{
    display:block;
    width:90%;
    margin:20px auto;
    padding:15px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#00c853,#009624);
    color:white;
    font-size:16px;
    cursor:pointer;
}

/* THANK YOU TEXT */
.thank-you{
    text-align:center;
    margin-top:20px;
    font-size:16px;
    font-weight:bold;
    color:#555;
}

/* ✅ HIDE BUTTON WHEN PRINTING */
@media print {
    .btn {
        display: none;
    }

    body{
        background:white;
    }

    .ticket{
        box-shadow:none;
        margin:0;
        width:100%;
    }
}

</style>

<script>
function makePayment(){
    alert("Payment Successful ✅");

    // Print (Download)
    window.print();
}
</script>

</head>

<body>

<div class="ticket">

<div class="header">
    ✈ FlyRoute E-Ticket
</div>

<div class="content">

<div class="row">
    <div><b>From:</b> <?php echo $booking['source']; ?></div>
    <div><b>To:</b> <?php echo $booking['destination']; ?></div>
</div>

<div class="row">
    <div><b>Travel Date:</b> <?php echo $booking['travel_date']; ?></div>
    <div><b>Seats:</b> <?php echo $booking['seats']; ?></div>
</div>

<div class="row">
    <div><b>Total Price:</b> ₹<?php echo $booking['total_price']; ?></div>
    <div><b>Booking ID:</b> <?php echo $booking['id']; ?></div>
</div>

<div class="section">
    <h3>Passengers</h3>

    <?php while($p = mysqli_fetch_assoc($passengers)){ ?>
        <div class="passenger">
            <b><?php echo $p['name']; ?></b><br>
            <?php echo $p['email']; ?><br>
            <?php echo $p['phone']; ?>
        </div>
    <?php } ?>

</div>

<!-- ✅ THANK YOU MESSAGE -->
<div class="thank-you">
    🙏 Thank you for choosing FlyRoute!
</div>

<!-- BUTTON (VISIBLE ONLY ON SCREEN) -->
<button class="btn" onclick="makePayment()">💳 Make Payment & Download Ticket</button>

</div>

</div>

</body>
</html>