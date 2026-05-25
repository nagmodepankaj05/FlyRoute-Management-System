<?php
session_start();

// Check role before destroying
$isAdmin = isset($_SESSION['admin']);

session_unset();
session_destroy();

if($isAdmin){
    header("Location: adminLogin.php");
} else {
    header("Location: loginPage.php");
}
exit();
?>