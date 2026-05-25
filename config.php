<?php
$servername = "localhost:3307/";
$username = "root";  // Apna username
$password = "";      // Apna password
$dbname = "skywings_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
