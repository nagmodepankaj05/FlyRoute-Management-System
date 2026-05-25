<?php
session_start();
include("config.php");

// Admin check
if(!isset($_SESSION['admin'])){
    header("Location: adminLogin.php");
    exit();
}

// COUNT DATA
$userCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$flightCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM flights"))['total'];
$bookingCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings"))['total'];

// ✅ TOTAL REVENUE
$revenueData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) as total_revenue FROM bookings"));
$totalRevenue = $revenueData['total_revenue'] ?? 0;

// DELETE USER
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("Location: adminDashboard.php");
}

// SEARCH USER
$search = "";
if(isset($_POST['search'])){
    $search = $_POST['search'];
    $users = mysqli_query($conn, "SELECT * FROM users 
        WHERE name LIKE '%$search%' OR email LIKE '%$search%'");
} else {
    $users = mysqli_query($conn, "SELECT * FROM users");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background:#0f2027;
    color:white;
}

/* Navbar */
.navbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    background:#111;
    padding:15px 30px;
}

.logo{
    font-size:20px;
    font-weight:bold;
}

.title{
    position:absolute;
    left:50%;
    transform:translateX(-50%);
    font-size:22px;
    font-weight:bold;
}

/* Cards */
.cards{
    display:flex;
    gap:20px;
    padding:20px;
}

.card{
    flex:1;
    background:#1c1c1c;
    padding:25px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 10px 20px rgba(0,0,0,0.4);
}

.card h1{
    margin:10px 0;
}

/* Buttons */
.card-btn{
    margin-top:10px;
    padding:10px 15px;
    border:none;
    border-radius:20px;
    background: linear-gradient(135deg,#ff9a00,#ff3c00);
    color:white;
    cursor:pointer;
    transition:0.3s;
}

.card-btn:hover{
    transform:scale(1.05);
}

/* ✅ Revenue Box */
.revenue-box{
    width:90%;
    margin:20px auto;
    background: linear-gradient(135deg,#00c853,#009624);
    padding:30px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,0.4);
}

.revenue-box h1{
    font-size:40px;
    margin:10px 0;
}

/* Search */
.search-box{
    padding:20px;
    text-align:center;
}

.search-box input{
    width:50%;
    padding:12px;
    border-radius:25px;
    border:none;
}

.search-box button{
    padding:12px 20px;
    border:none;
    border-radius:25px;
    background:#ff6a00;
    color:white;
    cursor:pointer;
}

/* Table */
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

.delete-btn{
    padding:6px 12px;
    background:red;
    color:white;
    border:none;
    cursor:pointer;
    border-radius:5px;
}
</style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">✈ FlyRoute</div>
    <div class="title">Admin Dashboard</div>
    <div>
        <a href="logout.php" style="color:white;">Logout</a>
    </div>
</div>

<!-- Cards -->
<div class="cards">
    <div class="card">
        <h3>Total Users</h3>
        <h1><?php echo $userCount; ?></h1>
        <a href="userDetails.php">
            <button class="card-btn">View Users</button>
        </a>
    </div>

    <div class="card">
        <h3>Total Flights</h3>
        <h1><?php echo $flightCount; ?></h1>
        <a href="flightDetails.php">
            <button class="card-btn">View Flights</button>
        </a>
    </div>

    <div class="card">
        <h3>Total Bookings</h3>
        <h1><?php echo $bookingCount; ?></h1>
        <a href="BookingDetails.php">
            <button class="card-btn">View Bookings</button>
        </a>
    </div>
</div>

<!-- ✅ BIG REVENUE BOX -->
<div class="revenue-box">
    <h2>💰 Total Revenue</h2>
    <h1>₹<?php echo number_format($totalRevenue); ?></h1>
    <p>Based on all confirmed bookings</p>
    <a href="revenue.php">
    <button class="card-btn">📊 View Revenue Analytics</button>
</a>
</div>

<!-- Search -->
<div class="search-box">
    <form method="POST">
        <input type="text" name="search" placeholder="Search users by name or email..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>
</div>

<!-- Users Table -->
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($users)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td>
        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this user?')">
            <button class="delete-btn">Delete</button>
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>