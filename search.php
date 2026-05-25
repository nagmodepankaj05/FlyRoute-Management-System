<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FlyRoute - Search Flights</title>

<style>

/* BODY */
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#1a0f05,#ff6a00);
    color:#333;
}

/* CONTAINER */
.container{
    max-width:1100px;
    margin:auto;
    padding:20px;
}

/* TITLE */
h2{
    text-align:center;
    color:white;
    margin-bottom:20px;
}

/* SEARCH BOX */
.search-box{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    padding:20px;
    border-radius:15px;
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    justify-content:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* INPUTS */
.search-box input{
    padding:12px;
    border:none;
    border-radius:8px;
    outline:none;
    width:180px;
}

/* BUTTON */
.search-box button{
    padding:12px 20px;
    border:none;
    border-radius:25px;
    background: linear-gradient(135deg,#ff8c00,#ff3c00);
    color:white;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}

.search-box button:hover{
    transform:scale(1.05);
}

/* RESULTS */
.results{
    margin-top:30px;
}

/* CARD */
.card{
    background:white;
    border-radius:15px;
    padding:20px;
    margin-bottom:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

/* LEFT */
.flight-info{
    line-height:1.6;
}

/* PRICE */
.price{
    font-size:20px;
    font-weight:bold;
    color:#ff3c00;
}

/* BUTTON */
.book-btn {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 25px;
    background: linear-gradient(135deg,#ff8c00,#ff3c00);
    color: white;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    position: relative;
    right: 30px;
    top: 10px;
}

.book-btn:hover {
    transform: scale(1.05);
}

/* NO RESULT */
.no-result{
    text-align:center;
    color:white;
    font-size:18px;
    margin-top:20px;
}

</style>
</head>

<body>

<div class="container">

<h2>✈ Search Flights</h2>

<!-- SEARCH FORM -->
<form method="GET" class="search-box">

    <input type="text" name="source" placeholder="From (City)">
    <input type="text" name="destination" placeholder="To (City)">
    <input type="date" name="date">

    <button type="submit">Search</button>

</form>

<!-- RESULTS -->
<div class="results">

<?php

// DEFAULT QUERY (SHOW ALL)
$query = "SELECT * FROM flights";

// IF SEARCH IS USED
if(isset($_GET['source']) && isset($_GET['destination']) && $_GET['source'] != "" && $_GET['destination'] != ""){
    
    $source = mysqli_real_escape_string($conn, $_GET['source']);
    $destination = mysqli_real_escape_string($conn, $_GET['destination']);

    $query = "SELECT * FROM flights 
              WHERE source='$source' 
              AND destination='$destination'";
}

// EXECUTE QUERY
$result = mysqli_query($conn, $query);

// SHOW RESULTS
if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){
?>

    <div class="card">
        
        <div class="flight-info">
            <h3><?php echo $row['airline']; ?> ✈</h3>
            <p><?php echo $row['source']; ?> → <?php echo $row['destination']; ?></p>
            <p><?php echo $row['departure_time']; ?> - <?php echo $row['arrival_time']; ?></p>
        </div>

        <div>
            <div class="price">₹<?php echo $row['price']; ?></div>
            <a class="book-btn" href="booking.php?flight_id=<?php echo $row['id']; ?>">
                Book Now
            </a>
        </div>

    </div>

<?php
    }

} else {
    echo "<div class='no-result'>❌ No flights found</div>";
}
?>

</div>

</div>

</body>
</html>