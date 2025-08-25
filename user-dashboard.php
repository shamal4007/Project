<head><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    // Redirect to login if user is not logged in
    header("Location: login.php");
    exit();
}
include 'include/navbar.php';
echo "Welcome, " . $_SESSION['name'];
?>
