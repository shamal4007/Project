<?php
// Database connection
$servername = "localhost"; // Change if needed // another server ip add.

$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "telemedicine"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
/// hjjbijob
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $contact_number = mysqli_real_escape_string($conn, $_POST['contact']);
    $alt_contact = mysqli_real_escape_string($conn, $_POST['altContact']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate']);

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // SQL query to insert data
    $sql = "INSERT INTO users (name, contact_number, alternate_contact_number, email, password, address, city, pincode, birthdate) 
            VALUES ('$name', '$contact_number', '$alt_contact', '$email', '$hashed_password', '$address', '$city', '$pincode', '$birthdate')";

    if ($conn->query($sql) === TRUE) {
        // Get the last inserted ID (which will be the user ID)
        $user_id = $conn->insert_id;
        
        // Show a JavaScript alert with email and user ID, and redirect to login page
        echo "<script>
            alert('Registered successfully!\\nYour User ID: $user_id\\nYour Email: $email');
            window.location.href = 'login.php'; // Redirect to login page after alert
        </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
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
        <center>Telemedicine - User Registration</center>
    </div>
    <form class="p-3 mt-3" method="POST" action="register-user.php">
        <div class="form-field d-flex align-items-center">
            <span class="far fa-user"></span>
            <input type="text" name="name" id="name" placeholder="Full Name">
        </div>
        <div class="form-field d-flex align-items-center">
            <span class="fas fa-phone"></span>
            <input type="tel" name="contact" id="contact" placeholder="Contact Number">
        </div>
        <div class="form-field d-flex align-items-center">
            <span class="fas fa-phone-alt"></span>
            <input type="tel" name="altContact" id="altContact" placeholder="Alternate Contact Number">
        </div>
        <div class="form-field d-flex align-items-center">
            <span class="far fa-envelope"></span>
            <input type="email" name="email" id="email" placeholder="Email">
        </div>
        <div class="form-field d-flex align-items-center">
            <span class="fas fa-key"></span>
            <input type="password" name="password" id="password" placeholder="Password">
        </div>
        <div class="form-field d-flex align-items-center">
            <span class="fas fa-home"></span>
            <input type="text" name="address" id="address" placeholder="Address">
        </div>
        <div class="form-field d-flex align-items-center">
            <span class="fas fa-city"></span>
            <input type="text" name="city" id="city" placeholder="City">
        </div>
        <div class="form-field d-flex align-items-center">
            <span class="fas fa-map-pin"></span>
            <input type="text" name="pincode" id="pincode" placeholder="Pincode">
        </div>
        <div class="form-field d-flex align-items-center">
            <span class="fas fa-calendar-alt"></span>
            <input type="date" name="birthdate" id="birthdate" placeholder="Birthdate">
        </div>
        <button class="btn mt-3">Register</button>
    </form>
    <div class="text-center fs-6">
        <a href="#">Already have an account? Login</a>
    </div>
</div>
