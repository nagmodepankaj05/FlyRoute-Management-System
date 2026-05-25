<?php
session_start();
include("config.php");

// Admin check
if(!isset($_SESSION['admin'])){
    header("Location: adminLogin.php");
    exit();
}

// Check ID
if(!isset($_GET['id'])){
    header("Location: bookingDetails.php");
    exit();
}

$id = $_GET['id'];

// Fetch booking
$booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bookings WHERE id='$id'"));

// Fetch users & flights
$users = mysqli_query($conn, "SELECT * FROM users");
$flights = mysqli_query($conn, "SELECT * FROM flights");

// Fetch passengers
$passengers = mysqli_query($conn, "SELECT * FROM passengers WHERE booking_id='$id'");

// UPDATE LOGIC
if(isset($_POST['updateBooking'])){

    $user_id = $_POST['user_id'];
    $flight_id = $_POST['flight_id'];
    $seats = $_POST['seats'];
    $travel_date = $_POST['travel_date'];

    // Get selected user
    $u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));

    // Get selected flight
    $f = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM flights WHERE id='$flight_id'"));

    $total_price = $seats * $f['price'];

    // Update booking
    mysqli_query($conn, "UPDATE bookings SET
        user_name = '{$u['name']}',
        flight_id = '$flight_id',
        source = '{$f['source']}',
        destination = '{$f['destination']}',
        seats = '$seats',
        total_price = '$total_price',
        travel_date = '$travel_date'
        WHERE id='$id'
    ");

    // Delete old passengers
    mysqli_query($conn, "DELETE FROM passengers WHERE booking_id='$id'");

    // Insert updated passengers
    foreach($_POST['pname'] as $key => $pname){

        $pemail = $_POST['pemail'][$key];
        $pphone = $_POST['pphone'][$key];

        mysqli_query($conn, "INSERT INTO passengers
        (booking_id, name, email, phone)
        VALUES ('$id','$pname','$pemail','$pphone')");
    }

    echo "<script>alert('Booking Updated Successfully'); window.location='bookingDetails.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Booking</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:450px;
    padding:30px;
    border-radius:15px;
    background:white;
}

input, select{
    width:100%;
    padding:12px;
    margin:8px 0;
    border-radius:10px;
    border:1px solid #ddd;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background: linear-gradient(135deg,#ff9a00,#ff3c00);
    color:white;
    cursor:pointer;
}

.passenger{
    background:#f9f9f9;
    padding:10px;
    margin-top:10px;
    border-radius:10px;
    position:relative;
}

.remove-btn{
    position:absolute;
    top:5px;
    right:5px;
    background:red;
    color:white;
    border:none;
    border-radius:5px;
    padding:5px;
    cursor:pointer;
}

label{
    font-weight:600;
}
</style>

<script>
function updatePassengers(){
    let seats = document.getElementById("seats").value;
    let container = document.getElementById("passengerFields");

    let current = container.children.length;

    // Add passengers if needed
    for(let i = current + 1; i <= seats; i++){
        container.innerHTML += `
        <div class="passenger">
            <button type="button" class="remove-btn" onclick="this.parentElement.remove()">X</button>
            <h4>Passenger ${i}</h4>
            <input type="text" name="pname[]" placeholder="Name" required>
            <input type="email" name="pemail[]" placeholder="Email" required>
            <input type="text" name="pphone[]" placeholder="Phone" required>
        </div>`;
    }

    // Remove extra passengers
    while(container.children.length > seats){
        container.removeChild(container.lastChild);
    }
}
</script>

</head>

<body>

<div class="container">

<h2>✈ Edit Booking</h2>

<form method="POST">

<label>Select User</label>
<select name="user_id" required>
<?php while($u = mysqli_fetch_assoc($users)){ ?>
    <option value="<?php echo $u['id']; ?>"
        <?php if($u['name'] == $booking['user_name']) echo "selected"; ?>>
        <?php echo $u['name']." (".$u['email'].")"; ?>
    </option>
<?php } ?>
</select>

<label>Select Flight</label>
<select name="flight_id" required>
<?php while($f = mysqli_fetch_assoc($flights)){ ?>
    <option value="<?php echo $f['id']; ?>"
        <?php if($f['id'] == $booking['flight_id']) echo "selected"; ?>>
        <?php echo $f['airline']." (".$f['source']." → ".$f['destination'].")"; ?>
    </option>
<?php } ?>
</select>

<label>Travel Date</label>
<input type="date" name="travel_date"
value="<?php echo $booking['travel_date']; ?>" required>

<label>Seats</label>
<input type="number" id="seats" name="seats"
value="<?php echo $booking['seats']; ?>"
min="1" onchange="updatePassengers()" required>

<h3>Passengers</h3>

<div id="passengerFields">

<?php 
$i = 1;
while($p = mysqli_fetch_assoc($passengers)){ 
?>

<div class="passenger">
    <button type="button" class="remove-btn" onclick="this.parentElement.remove()">X</button>
    <h4>Passenger <?php echo $i++; ?></h4>

    <input type="text" name="pname[]" value="<?php echo $p['name']; ?>" required>
    <input type="email" name="pemail[]" value="<?php echo $p['email']; ?>" required>
    <input type="text" name="pphone[]" value="<?php echo $p['phone']; ?>" required>
</div>

<?php } ?>

</div>

<button type="submit" name="updateBooking">Update Booking</button>

</form>

</div>

</body>
</html>