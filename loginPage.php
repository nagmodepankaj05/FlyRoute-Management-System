<?php
session_start();
include("config.php");

$error = "";

if (isset($_POST['login'])) {

    $email = $_POST['username'];   // actually email
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        // VERIFY PASSWORD (VERY IMPORTANT)
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['name'];
            header("Location: userProfile.php");
            exit();
        } else {
            $error = "Wrong Password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>FlyRoute Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: radial-gradient(circle at top, #1e293b, #0f172a 70%);
            overflow: hidden;
        }

        /* Soft glowing orbs (modern look) */
        body::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 140, 0, 0.4);
            filter: blur(140px);
            top: -100px;
            left: -100px;
        }

        body::after {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 80, 0, 0.3);
            filter: blur(140px);
            bottom: -100px;
            right: -100px;
        }

        /* Glass Card */
        .container {
            position: relative;
            width: 340px;
            padding: 35px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(25px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
            color: white;
            text-align: center;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Title */
        .container h2 {
            margin-bottom: 25px;
            font-weight: 600;
        }

        /* Input Group */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            outline: none;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font-size: 14px;
        }

        /* Floating Label */
        .input-group label {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #ddd;
            font-size: 14px;
            pointer-events: none;
            transition: 0.3s;
        }

        .input-group input:focus+label,
        .input-group input:valid+label {
            top: -8px;
            left: 10px;
            font-size: 12px;
            background: #1a0f05;
            padding: 0 5px;
        }

        /* Button */
        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 25px;
            background: linear-gradient(135deg, #ff8c00, #ff3c00);
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        /* Error */
        .error {
            color: #ffd1c1;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .link {
            margin-top: 15px;
            font-size: 13px;
        }

        .link a {
            color: #ff8c00;
            text-decoration: none;
        }

        /* Footer text */
        .footer {
            margin-top: 15px;
            font-size: 13px;
            color: #ccc;
        }

        /* Responsive */
        @media(max-width:400px) {
            .container {
                width: 90%;
                padding: 25px;
            }
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>✈ FlyRoute Login</h2>

        <?php if ($error != "") echo "<div class='error'>$error</div>"; ?>

        <form method="POST">

            <div class="input-group">
                <input type="text" name="username" required>
                <label>Email Address</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit" name="login" class="btn">Login</button>

        </form>

        <div class="footer">
            Secure access to your flight system ✈
        </div>
        <div class="link">
            Don't have an account? <a href="signup.php">Sign-Up</a>
        </div>
    </div>

</body>

</html>