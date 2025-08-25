<?php
// credentials are stored in session
session_start();

// Database connection
$servername = "localhost"; // Change if needed
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "telemedicine"; // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//databaseconnection
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = mysqli_real_escape_string($conn, $_POST['login']); // Email or user ID
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query to check for email or user ID
    $sql = "SELECT * FROM users WHERE email = '$login' OR id = '$login' LIMIT 1";
    $result = $conn->query($sql);
// created connection for further process verifying password
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Start session and store user info
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['name'] = $user['name'];

            // Redirect to dashboard or homepage java
            header("Location: user-dashboard/user-dashboard.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password'); window.location.href = 'login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found with this Email or User ID'); window.location.href = 'login.php';</script>";
    }
}

$conn->close();
?>

<head>
    <link href="css/login-form.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>






<div class="wrapper">
    <div class="logo">
        <img src="images/dr-logo-login.png" alt="">
    </div>
    <div class="text-center mt-4 name">
        <br><center>Telemedicine</center><br>
    </div>
    <form class="p-3 mt-3 my-3" method="POST" action="login.php">
        <div class="form-field d-flex align-items-center">
            <span class="far fa-user"></span>
            <input type="text" name="login" id="login" placeholder="Email or User ID" required>
        </div>
        <div class="form-field d-flex align-items-center">
            <span class="fas fa-key"></span>
            <input type="password" name="password" id="pwd" placeholder="Password" required>
        </div>
        <button class="btn mt-3">Login</button>
    </form>
    <div class="text-center fs-6">
        <center><a href="register-user.php">Don't Have Account?</a></center>
    </div>
</div>
