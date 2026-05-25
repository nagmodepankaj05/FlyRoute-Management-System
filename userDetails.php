<?php
session_start();
include("config.php");

// Admin check
if(!isset($_SESSION['admin'])){
    header("Location: adminLogin.php");
    exit();
}

// TOTAL USERS
$userCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];

// DELETE USER
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("Location: userDetails.php");
}

// SEARCH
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
<title>User Details</title>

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
    font-weight:500;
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
        <h3>Total Users</h3>
        <h1><?php echo $userCount; ?></h1>
    </div>

    <div class="box">
        <h3>Add User</h3>
        <a href="addUser.php">
            <button class="btn">Add User</button>
        </a>
    </div>
</div>

<!-- SEARCH -->
<div class="search-box">
    <form method="POST">
        <input type="text" name="search" placeholder="Search users..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>
</div>

<!-- USER TABLE -->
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
        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete user?')">
            <button class="action-btn delete">Delete</button>
        </a>

        <a href="editUser.php?id=<?php echo $row['id']; ?>">
            <button class="action-btn edit">Edit</button>
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>