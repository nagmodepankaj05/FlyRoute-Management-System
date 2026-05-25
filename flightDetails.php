<?php
session_start();
include("config.php");

// Admin check
if (!isset($_SESSION['admin'])) {
    header("Location: adminLogin.php");
    exit();
}

// TOTAL FLIGHTS
$flightCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM flights"))['total'];

// DELETE FLIGHT
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM flights WHERE id='$id'");
    header("Location: flightDetails.php");
}

// SEARCH
$search = "";
if (isset($_POST['search'])) {
    $search = $_POST['search'];
    $flights = mysqli_query($conn, "SELECT * FROM flights 
        WHERE airline LIKE '%$search%' 
        OR source LIKE '%$search%' 
        OR destination LIKE '%$search%'");
} else {
    $flights = mysqli_query($conn, "SELECT * FROM flights");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Flight Details</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #0f2027;
            color: white;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #111;
            padding: 15px 30px;
        }

        .menu {
            display: flex;
            gap: 20px;
        }

        .menu a {
            color: white;
            text-decoration: none;
        }

        /* BOXES */
        .boxes {
            display: flex;
            gap: 20px;
            padding: 20px;
        }

        .box {
            flex: 1;
            background: #1c1c1c;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
        }

        /* TABLE */
        table {
            width: 95%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #1c1c1c;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #333;
            text-align: center;
        }

        th {
            background: #ff6a00;
        }

        .action-btn {
            padding: 6px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 2px;
        }
        /* SEARCH */ .search-box{ text-align:center; margin:20px; } .search-box input{ width:50%; padding:12px; border-radius:25px; border:none; } .search-box button{ padding:12px; border:none; border-radius:25px; background:#ff6a00; color:white; cursor:pointer; }
        .btn {
            margin-top: 10px;
            padding: 10px 15px;
            border: none;
            border-radius: 20px;
            background: linear-gradient(135deg, #ff9a00, #ff3c00);
            color: white;
            cursor: pointer;
        }

        .delete {
            background: red;
            color: white;
        }

        .edit {
            background: green;
            color: white;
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

    <div class="boxes">
        <div class="box">
            <h3>Total Flights</h3>
            <h1><?php echo $flightCount; ?></h1>
        </div>

        <div class="box">
            <h3>Add Flight</h3>
            <a href="addFlight.php">
                <button class="btn">Add Flight</button>
            </a>
        </div>
    </div>
    <div class="search-box">
        <form method="POST"> <input type="text" name="search" placeholder="Search flights..." value="<?php echo $search; ?>"> <button type="submit">Search</button> </form>
    </div>
    <!-- TABLE -->
    <table>
        <tr>
            <th>ID</th>
            <th>Airline</th>
            <th>Source</th>
            <th>Destination</th>
            <th>Departure</th> <!-- ✅ NEW -->
            <th>Arrival</th> <!-- ✅ NEW -->
            <th>Price</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($flights)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['airline']; ?></td>
                <td><?php echo $row['source']; ?></td>
                <td><?php echo $row['destination']; ?></td>

                <!-- ✅ SHOW TIME -->
                <td><?php echo $row['departure_time']; ?></td>
                <td><?php echo $row['arrival_time']; ?></td>

                <td>₹<?php echo $row['price']; ?></td>

                <td>
                    <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete flight?')">
                        <button class="action-btn delete">Delete</button>
                    </a>

                    <a href="editFlight.php?id=<?php echo $row['id']; ?>">
                        <button class="action-btn edit">Edit</button>
                    </a>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>

</html>