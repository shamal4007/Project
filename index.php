<?php
include '../user/include/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM Doctors WHERE Email = ?");
    $stmt->execute([$email]);
    $doctor = $stmt->fetch();

    if ($doctor && password_verify($password, $doctor['Password'])) {
        $_SESSION['doctor_id'] = $doctor['DoctorID'];
        header("Location: dr-dashboard.php"); // Redirect to dashboard
        exit();
    } else {
        echo "Invalid email or password!";
    }
}
?>





<head>
    <link href="../user/css/login-form.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>


<div class="wrapper">
    <div class="logo">
        <img src="../user/images/dr-logo-login.png" alt="">
    </div>
    <div class="text-center mt-4 name">
        <br><center>Doctor Login Panel</center><br>
    </div>
    <form class="p-3 mt-3 my-3" method="POST">
        <div class="form-field d-flex align-items-center">
            <span class="far fa-user"></span>
            <input type="email" name="email" id="email" placeholder="Email or User ID" required>
        </div>
        <div class="form-field d-flex align-items-center">
            <span class="fas fa-key"></span>
            <input type="password" name="password" id="pwd" placeholder="Password" required>
        </div>
        <button type="submit" class="btn mt-3">Login</button>
    </form>
    
</div>
