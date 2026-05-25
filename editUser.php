<?php
session_start();
include("config.php");

// Admin check
if(!isset($_SESSION['admin'])){
    header("Location: adminLogin.php");
    exit();
}

// GET USER ID
$id = $_GET['id'];

// FETCH USER DATA
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($result);

// UPDATE USER
if(isset($_POST['updateUser'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    // If password not empty → update it
    if(!empty($password)){
        $password = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users 
            SET name='$name', email='$email', phone='$phone', password='$password'
            WHERE id='$id'");
    } else {
        // If password empty → keep old password
        mysqli_query($conn, "UPDATE users 
            SET name='$name', email='$email', phone='$phone'
            WHERE id='$id'");
    }

    echo "<script>alert('User Updated Successfully'); window.location='userDetails.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>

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

/* FORM */
.container{
    width:400px;
    margin:50px auto;
    background:#1c1c1c;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 20px rgba(0,0,0,0.4);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:25px;
    background:linear-gradient(135deg,#ff9a00,#ff3c00);
    color:white;
    cursor:pointer;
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
    </div>

    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- FORM -->
<div class="container">
    <h2>Edit User</h2>

    <form method="POST">
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
        <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required>

        <!-- Leave blank if you don't want to change password -->
        <input type="password" name="password" placeholder="New Password (optional)">

        <button type="submit" name="updateUser">Update User</button>
    </form>
</div>

</body>
</html>