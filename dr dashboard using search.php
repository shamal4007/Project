<?php
include '../user/include/db.php';
session_start();

if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

$doctorID = $_SESSION['doctor_id'];

// Fetch doctor information
$stmt = $pdo->prepare("SELECT * FROM Doctors WHERE DoctorID = ?");
$stmt->execute([$doctorID]);
$doctor = $stmt->fetch();

if (!$doctor) {
    echo "Doctor not found!";
    exit();
}

// Fetch specializations for the doctor
$stmt = $pdo->prepare("SELECT sp.SpecializationName 
                        FROM sp_dr_fields sp
                        JOIN DoctorSpecializations ds ON sp.SpecializationID = ds.SpecializationID
                        WHERE ds.DoctorID = ?");
$stmt->execute([$doctorID]);
$specializations = $stmt->fetchAll();

// Handle patient search
$search_results = [];
if (isset($_POST['search'])) {
    $search_term = $_POST['search_term'];

    // Search patients by name or PR No
    $stmt = $pdo->prepare("SELECT * FROM users WHERE Name LIKE ? OR PR_No LIKE ?");
    $stmt->execute(["%$search_term%", "%$search_term%"]);
    $search_results = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
</head>
<body>
    <h2>Doctor Dashboard</h2>
    <h3>Welcome, <?php echo htmlspecialchars($doctor['FirstName']) . ' ' . htmlspecialchars($doctor['LastName']); ?></h3>
    <p>Email: <?php echo htmlspecialchars($doctor['Email']); ?></p>
    <p>Phone: <?php echo htmlspecialchars($doctor['PhoneNumber']); ?></p>
    <p>Registration Number: <?php echo htmlspecialchars($doctor['RegistrationNumber']); ?></p>
    <p>Clinic Address: <?php echo htmlspecialchars($doctor['ClinicAddress']); ?></p>
    <p>City: <?php echo htmlspecialchars($doctor['City']); ?></p>
    <p>State: <?php echo htmlspecialchars($doctor['State']); ?></p>
    <p>Country: <?php echo htmlspecialchars($doctor['Country']); ?></p>
    <p>Pincode: <?php echo htmlspecialchars($doctor['Pincode']); ?></p>

    <h4>Specializations:</h4>
    <ul>
        <?php foreach ($specializations as $specialization): ?>
            <li><?php echo htmlspecialchars($specialization['SpecializationName']); ?></li>
        <?php endforeach; ?>
    </ul>

    <h4>Search Patients:</h4>
    <form method="POST" action="">
        <input type="text" name="search_term" placeholder="Enter patient name or PR No" required>
        <button type="submit">Search</button>
    </form>

    <?php if (!empty($search_results)): ?>
        <h4>Search Results:</h4>
        <ul>
            <?php foreach ($search_results as $patient): ?>
                <li>
                    Name: <?php echo htmlspecialchars($patient['Name']); ?>,
                    PR No: <?php echo htmlspecialchars($patient['PR_No']); ?>
                    <!-- Add any other patient details you'd like to show -->
                </li>
            <?php endforeach; ?>
        </ul>
    <?php elseif (isset($_POST['search'])): ?>
        <p>No results found for "<?php echo htmlspecialchars($search_term); ?>".</p>
    <?php endif; ?>

    <a href="logout.php">Logout</a>
</body>
</html>
