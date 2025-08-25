<?php
include '../user/include/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $phoneNumber = $_POST['phoneNumber'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $registrationNumber = $_POST['registrationNumber'];
    $pincode = $_POST['pincode'];
    $clinicAddress = $_POST['clinicAddress'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $country = $_POST['country'];

    // Insert doctor into Doctors table
    $stmt = $pdo->prepare("INSERT INTO Doctors (FirstName, LastName, Email, PhoneNumber, Password, RegistrationNumber, Pincode, ClinicAddress, City, State, Country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$firstName, $lastName, $email, $phoneNumber, $password, $registrationNumber, $pincode, $clinicAddress, $city, $state, $country]);
    
    // Get the last inserted doctor ID
    $doctorID = $pdo->lastInsertId();
    
    // Insert specializations
    if (isset($_POST['specializations'])) {
        foreach ($_POST['specializations'] as $specializationID) {
            $stmt = $pdo->prepare("INSERT INTO DoctorSpecializations (DoctorID, SpecializationID) VALUES (?, ?)");
            $stmt->execute([$doctorID, $specializationID]);
        }
    }
    
    echo "Registration successful!";
}

// Fetch specializations from sp_dr_fields
$stmt = $pdo->query("SELECT * FROM sp_dr_fields");
$specializations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Registration</title>
</head>
<body>
    <h2>Doctor Registration</h2>
    <form method="post">
        <input type="text" name="firstName" required placeholder="First Name">
        <input type="text" name="lastName" required placeholder="Last Name">
        <input type="email" name="email" required placeholder="Email">
        <input type="text" name="phoneNumber" placeholder="Phone Number">
        <input type="password" name="password" required placeholder="Password">
        <input type="text" name="registrationNumber" required placeholder="Registration Number">
        <input type="text" name="pincode" placeholder="Pincode">
        <input type="text" name="clinicAddress" placeholder="Clinic Address">
        <input type="text" name="city" placeholder="City">
        <input type="text" name="state" placeholder="State">
        <input type="text" name="country" placeholder="Country">
        
        <h4>Select Specializations:</h4>
        <?php foreach ($specializations as $specialization): ?>
            <label>
                <input type="checkbox" name="specializations[]" value="<?php echo $specialization['SpecializationID']; ?>">
                <?php echo htmlspecialchars($specialization['SpecializationName']); ?>
            </label><br>
        <?php endforeach; ?>
        
        <button type="submit">Register</button>
    </form>
</body>
</html>
