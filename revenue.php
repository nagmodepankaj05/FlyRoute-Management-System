<?php
session_start();
include("config.php");

if(!isset($_SESSION['admin'])){
    header("Location: adminLogin.php");
    exit();
}

// Monthly Filter
$month = isset($_GET['month']) ? $_GET['month'] : date('m');

// Revenue by day
$revenueData = mysqli_query($conn, "
SELECT DATE(travel_date) as day, SUM(total_price) as total 
FROM bookings 
WHERE MONTH(travel_date)='$month'
GROUP BY DATE(travel_date)
");

// Store for chart
$days = [];
$totals = [];

while($row = mysqli_fetch_assoc($revenueData)){
    $days[] = $row['day'];
    $totals[] = $row['total'];
}

// Most booked routes
$routes = mysqli_query($conn, "
SELECT source, destination, COUNT(*) as total 
FROM bookings 
GROUP BY source, destination 
ORDER BY total DESC LIMIT 5
");

// Total revenue
$totalRevenue = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT SUM(total_price) as total FROM bookings
"))['total'] ?? 0;

// Total bookings
$totalBookings = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT COUNT(*) as total FROM bookings
"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Revenue Analytics</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:#0f2027;
    color:white;
}

.container{
    width:90%;
    margin:auto;
    padding:20px;
}

h2{
    text-align:center;
}

/* Box */
.box{
    background:#1c1c1c;
    padding:20px;
    border-radius:12px;
    margin-top:20px;
}

/* Filter */
.filter{
    text-align:center;
    margin:20px;
}

select{
    padding:10px;
    border-radius:8px;
}

/* Route List */
.route{
    padding:10px;
    border-bottom:1px solid #333;
}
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

</style>
</head>

<body>

<div class="navbar">
    <div>✈ FlyRoute</div>

    <div class="menu">
        <a href="userDetails.php">Users</a>
        <a href="flightDetails.php">Flights</a>
        <a href="bookingDetails.php">Bookings</a>
        <a href="revenue.php">Revenue</a>
    </div>

    <div><a href="logout.php" style="color:white;">Logout</a></div>
</div>
<div class="container">

<h2>📊 Revenue Analytics</h2>

<!-- Filter -->
<div class="filter">
<form method="GET">
    <select name="month" onchange="this.form.submit()">
        <?php for($i=1;$i<=12;$i++){ ?>
            <option value="<?php echo $i; ?>" <?php if($month==$i) echo "selected"; ?>>
                Month <?php echo $i; ?>
            </option>
        <?php } ?>
    </select>
</form>
</div>

<!-- Revenue Graph -->
<div class="box">
    <h3>📈 Monthly Revenue Graph</h3>
    <canvas id="revenueChart"></canvas>
</div>

<!-- Most Booked Routes -->
<div class="box">
    <h3>🏆 Most Booked Routes</h3>

    <?php while($r = mysqli_fetch_assoc($routes)){ ?>
        <div class="route">
            <?php echo $r['source']." → ".$r['destination']; ?> 
            (<?php echo $r['total']; ?> bookings)
        </div>
    <?php } ?>
</div>

<!-- Growth Analytics -->
<div class="box">
    <h3>📊 Growth Analytics</h3>
    <p>Total Revenue: ₹<?php echo number_format($totalRevenue); ?></p>
    <p>Total Bookings: <?php echo $totalBookings; ?></p>
</div>

</div>

<script>
const ctx = document.getElementById('revenueChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($days); ?>,
        datasets: [{
            label: 'Revenue',
            data: <?php echo json_encode($totals); ?>,
            borderColor: 'orange',
            fill: false,
            tension: 0.3
        }]
    }
});
</script>

</body>
</html>