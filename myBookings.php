<?php
session_start();
include("config.php");

// Check login
if(!isset($_SESSION['user'])){
    header("Location: loginPage.php");
    exit();
}

$username = $_SESSION['user'];

// Cancel booking
if(isset($_GET['cancel'])){
    $id = $_GET['cancel'];

    mysqli_query($conn, "DELETE FROM bookings WHERE id='$id' AND user_name='$username'");
    mysqli_query($conn, "DELETE FROM passengers WHERE booking_id='$id'");

    header("Location: myBookings.php");
    exit();
}

// Fetch user bookings
$bookings = mysqli_query($conn, "
SELECT * FROM bookings 
WHERE user_name='$username'
ORDER BY travel_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background: linear-gradient(135deg,#1a0f05,#ff6a00);
}

/* Container */
.container{
    width:90%;
    margin:auto;
    padding:20px;
}

h2{
    text-align:center;
    color:white;
}

/* Card */
.card{
    background:white;
    padding:20px;
    border-radius:15px;
    margin:15px 0;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    transition:0.3s;
}

/* Past booking (faded) */
.past{
    opacity:0.5;
}

/* Info */
.info{
    line-height:1.6;
}

/* Buttons */
.actions{
    display:flex;
    flex-direction:column;
    gap:10px;
}

.btn{
    padding:10px 15px;
    border:none;
    border-radius:20px;
    cursor:pointer;
    color:white;
    text-decoration:none;
    text-align:center;
}

.download{
    background: linear-gradient(135deg,#00c853,#009624);
}

.cancel{
    background: red;
}
</style>
</head>

<body>

<div class="container">

<h2>📋 My Bookings</h2>

<?php
if(mysqli_num_rows($bookings) > 0){

    while($b = mysqli_fetch_assoc($bookings)){

        $isPast = (strtotime($b['travel_date']) < strtotime(date('Y-m-d')));
        $class = $isPast ? "card past" : "card";
?>

<div class="<?php echo $class; ?>">

    <div class="info">
        <h3><?php echo $b['source']." → ".$b['destination']; ?></h3>
        <p>📅 Travel Date: <?php echo $b['travel_date']; ?></p>
        <p>🎫 Seats: <?php echo $b['seats']; ?></p>
        <p>💰 ₹<?php echo $b['total_price']; ?></p>
        <p>🆔 Booking ID: <?php echo $b['id']; ?></p>
    </div>

    <div class="actions">

        <!-- Download Ticket -->
        <a href="ticket.php?booking_id=<?php echo $b['id']; ?>" class="btn download">
            ⬇ Download Ticket
        </a>

        <!-- Cancel Booking (only future bookings) -->
        <?php if(!$isPast){ ?>
        <a href="?cancel=<?php echo $b['id']; ?>" class="btn cancel" onclick="return confirm('Cancel this booking?')">
            ❌ Cancel Booking
        </a>
        <?php } ?>

    </div>

</div>

<?php
    }

} else {
    echo "<h3 style='color:white;text-align:center;'>No bookings found</h3>";
}
?>

</div>

</body>
</html>