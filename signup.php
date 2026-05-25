<?php
include("config.php");

$error = "";

if(isset($_POST['signup'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        $error = "Email already exists!";
    } else {

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert data
        $query = "INSERT INTO users (name, email, password, phone) 
                  VALUES ('$name', '$email', '$hashed_password', '$phone')";

        if(mysqli_query($conn, $query)){
            
            // Redirect to login page after success
            header("Location: loginPage.php?success=1");
            exit();

        } else {
            $error = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>FlyRoute Sign Up</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

/* Background */
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: radial-gradient(circle at top, #1e293b, #0f172a 70%);
    overflow:hidden;
}

body::before{
    content:"";
    position:absolute;
    width:400px;
    height:400px;
    background:rgba(255,140,0,0.4);
    filter:blur(140px);
    top:-100px;
    left:-100px;
}

body::after{
    content:"";
    position:absolute;
    width:400px;
    height:400px;
    background:rgba(255,80,0,0.3);
    filter:blur(140px);
    bottom:-100px;
    right:-100px;
}

/* Card */
.container{
    position:relative;
    width:360px;
    padding:35px;
    border-radius:20px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(25px);
    box-shadow:0 10px 40px rgba(0,0,0,0.6);
    color:white;
    text-align:center;
    border:1px solid rgba(255,255,255,0.1);
    z-index:1;
}

h2{
    margin-bottom:20px;
}

/* Input */
.input-group{
    position:relative;
    margin-bottom:18px;
}

.input-group input{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:rgba(255,255,255,0.15);
    color:white;
    outline:none;
}

/* Floating Label */
.input-group label{
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    color:#ccc;
    font-size:14px;
    transition:0.3s;
}

.input-group input:focus + label,
.input-group input:valid + label{
    top:-8px;
    font-size:12px;
    background:#0f172a;
    padding:0 5px;
}

/* Button */
.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:25px;
    background:linear-gradient(135deg,#ff8c00,#ff3c00);
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 20px rgba(0,0,0,0.3);
}

/* Error */
.error{
    color:#f87171;
    margin-bottom:10px;
}

/* Link */
.link{
    margin-top:15px;
    font-size:13px;
}

.link a{
    color:#ff8c00;
    text-decoration:none;
}

/* Responsive */
@media(max-width:400px){
    .container{
        width:90%;
    }
}
</style>

</head>

<body>

<div class="container">

<h2>✈ FlyRoute Sign Up</h2>

<?php if($error != "") echo "<div class='error'>$error</div>"; ?>

<form method="POST">

    <div class="input-group">
        <input type="text" name="name" required>
        <label>Full Name</label>
    </div>

    <div class="input-group">
        <input type="email" name="email" required>
        <label>Email Address</label>
    </div>

    <div class="input-group">
        <input type="password" name="password" required>
        <label>Password</label>
    </div>

    <div class="input-group">
        <input type="text" name="phone" required>
        <label>Phone Number</label>
    </div>

    <button type="submit" name="signup" class="btn">Create Account</button>

</form>

<div class="link">
    Already have an account? <a href="login.php">Login</a>
</div>

</div>

</body>
</html>