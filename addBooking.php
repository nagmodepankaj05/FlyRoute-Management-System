<?php
session_start();
include("config.php");

// Admin check
if(!isset($_SESSION['admin'])){
    header("Location: adminLogin.php");
    exit();
}

// Fetch users & flights
$users = mysqli_query($conn, "SELECT * FROM users");
$flights = mysqli_query($conn, "SELECT * FROM flights");

// BOOKING LOGIC
if(isset($_POST['book'])){

    $user_id = $_POST['user_id'];
    $flight_id = $_POST['flight_id'];
    $seats = $_POST['seats'];
    $travel_date = $_POST['travel_date'];

    // Get user & flight
    $u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
    $f = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM flights WHERE id='$flight_id'"));

    $total_price = $seats * $f['price'];

    // Insert booking
    mysqli_query($conn, "INSERT INTO bookings 
    (user_name, flight_id, source, destination, seats, total_price, travel_date)
    VALUES ('{$u['name']}','$flight_id','{$f['source']}','{$f['destination']}','$seats','$total_price','$travel_date')");

    $booking_id = mysqli_insert_id($conn);

    // Insert main user as Passenger 1
    mysqli_query($conn, "INSERT INTO passengers 
    (booking_id, name, email, phone)
    VALUES ('$booking_id','{$u['name']}','{$u['email']}','{$u['phone']}')");

    // Extra passengers
    if(isset($_POST['pname'])){
        foreach($_POST['pname'] as $key => $pname){
            $pemail = $_POST['pemail'][$key];
            $pphone = $_POST['pphone'][$key];

            mysqli_query($conn, "INSERT INTO passengers 
            (booking_id, name, email, phone)
            VALUES ('$booking_id','$pname','$pemail','$pphone')");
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
<title>Add Booking</title>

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
    box-shadow:0 20px 50px rgba(0,0,0,0.3);
}

/* Preview Box */
.preview{
    background:#f5f7fa;
    padding:12px;
    border-radius:10px;
    margin-bottom:15px;
    font-size:14px;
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
}

label{
    font-weight:600;
}
</style>

<script>
// Store data in JS
let usersData = {};
let flightsData = {};

<?php
mysqli_data_seek($users, 0);
while($u = mysqli_fetch_assoc($users)){
    echo "usersData[".$u['id']."] = {name:'".$u['name']."', email:'".$u['email']."', phone:'".$u['phone']."'};";
}

mysqli_data_seek($flights, 0);
while($f = mysqli_fetch_assoc($flights)){
    echo "flightsData[".$f['id']."] = {airline:'".$f['airline']."', source:'".$f['source']."', destination:'".$f['destination']."', price:'".$f['price']."'};";
}
?>

function showUser(){
    let id = document.getElementById("user").value;
    let u = usersData[id];

    if(u){
        document.getElementById("userPreview").innerHTML =
            `<b>${u.name}</b><br>${u.email}<br>${u.phone}`;
    }
}

function showFlight(){
    let id = document.getElementById("flight").value;
    let f = flightsData[id];

    if(f){
        document.getElementById("flightPreview").innerHTML =
            `<b>${f.airline}</b><br>${f.source} → ${f.destination}<br>₹${f.price}`;
    }
}

function generatePassengers(){
    let seats = document.getElementById("seats").value;
    let container = document.getElementById("passengerFields");

    container.innerHTML = "";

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

<h2>✈ Add Booking (Admin)</h2>

<form method="POST">

<label>Select User</label>
<select name="user_id" id="user" onchange="showUser()" required>
    <option value="">-- Select User --</option>
    <?php mysqli_data_seek($users, 0); while($u = mysqli_fetch_assoc($users)){ ?>
        <option value="<?php echo $u['id']; ?>">
            <?php echo $u['name']; ?>
        </option>
    <?php } ?>
</select>

<div class="preview" id="userPreview">User details will appear here</div>

<label>Select Flight</label>
<select name="flight_id" id="flight" onchange="showFlight()" required>
    <option value="">-- Select Flight --</option>
    <?php mysqli_data_seek($flights, 0); while($f = mysqli_fetch_assoc($flights)){ ?>
        <option value="<?php echo $f['id']; ?>">
            <?php echo $f['airline']." (".$f['source']." → ".$f['destination'].")"; ?>
        </option>
    <?php } ?>
</select>

<div class="preview" id="flightPreview">Flight details will appear here</div>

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