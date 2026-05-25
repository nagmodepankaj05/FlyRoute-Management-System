<?php
session_start();
include("config.php");

// Admin check
if(!isset($_SESSION['admin'])){
    header("Location: adminLogin.php");
    exit();
}

// TOTAL BOOKINGS
$bookingCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings"))['total'];

// DELETE BOOKING
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    // Delete passengers first (important)
    mysqli_query($conn, "DELETE FROM passengers WHERE booking_id='$id'");
    mysqli_query($conn, "DELETE FROM bookings WHERE id='$id'");

    header("Location: bookingDetails.php");
}

// SEARCH
$search = "";
if(isset($_POST['search'])){
    $search = $_POST['search'];

    $bookings = mysqli_query($conn, "
        SELECT * FROM bookings 
        WHERE user_name LIKE '%$search%' 
        OR source LIKE '%$search%' 
        OR destination LIKE '%$search%'
    ");
} else {
    $bookings = mysqli_query($conn, "SELECT * FROM bookings");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Details</title>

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

/* BOXES */
.boxes{
    display:flex;
    gap:20px;
    padding:20px;
}

.box{
    flex:1;
    background:#1c1c1c;
    padding:25px;
    border-radius:12px;
    text-align:center;
}

.btn{
    margin-top:10px;
    padding:10px 15px;
    border:none;
    border-radius:20px;
    background:linear-gradient(135deg,#ff9a00,#ff3c00);
    color:white;
    cursor:pointer;
}

/* SEARCH */
.search-box{
    text-align:center;
    margin:20px;
}

.search-box input{
    width:50%;
    padding:12px;
    border-radius:25px;
    border:none;
}

.search-box button{
    padding:12px;
    border:none;
    border-radius:25px;
    background:#ff6a00;
    color:white;
    cursor:pointer;
}

/* TABLE */
table{
    width:95%;
    margin:20px auto;
    border-collapse:collapse;
    background:#1c1c1c;
}

th, td{
    padding:12px;
    border:1px solid #333;
    text-align:center;
}

th{
    background:#ff6a00;
}

.action-btn{
    padding:6px 10px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    margin:2px;
}

.delete{
    background:red;
    color:white;
}

.edit{
    background:green;
    color:white;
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
        <a href="revenue.php">Revenue</a>
    </div>

    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- BOXES -->
<div class="boxes">
    <div class="box">
        <h3>Total Bookings</h3>
        <h1><?php echo $bookingCount; ?></h1>
    </div>

    <div class="box">
        <h3>Add Booking</h3>
        <a href="addBooking.php">
            <button class="btn">Add Booking</button>
        </a>
    </div>
</div>

<!-- SEARCH -->
<div class="search-box">
    <form method="POST">
        <input type="text" name="search" placeholder="Search bookings..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>
</div>

<!-- TABLE -->
<table>
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Flight ID</th>
    <th>Route</th>
    <th>Seats</th>
    <th>Total Price</th>
    <th>Travel Date</th>
    <th>Passengers</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($bookings)){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['user_name']; ?></td>
    <td><?php echo $row['flight_id']; ?></td>
    <td><?php echo $row['source']." → ".$row['destination']; ?></td>
    <td><?php echo $row['seats']; ?></td>
    <td>₹<?php echo $row['total_price']; ?></td>
    <td><?php echo $row['travel_date']; ?></td>

    <!-- PASSENGERS -->
    <td>
        <?php
        $pid = $row['id'];
        $passengers = mysqli_query($conn, "SELECT * FROM passengers WHERE booking_id='$pid'");

        while($p = mysqli_fetch_assoc($passengers)){
            echo $p['name']."<br>";
        }
        ?>
    </td>

    <td>
        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete booking?')">
            <button class="action-btn delete">Delete</button>
        </a>

        <a href="editBooking.php?id=<?php echo $row['id']; ?>">
            <button class="action-btn edit">Edit</button>
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>