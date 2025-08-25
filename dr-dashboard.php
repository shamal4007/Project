<?php
include '../user/include/db.php';
session_start();

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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
$search_term = ''; // Initialize the search term
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $search_term = trim($_POST['search_term']);

    // Check if search term is not empty
    if (!empty($search_term)) {
        // Search patients by name or PR No
        $stmt = $pdo->prepare("SELECT * FROM users WHERE name LIKE ? OR id LIKE ?");
        $stmt->execute(["%$search_term%", "%$search_term%"]);
        $search_results = $stmt->fetchAll();

        // Check for SQL errors
        if ($stmt->errorCode() !== '00000') {
            echo "SQL Error: " . implode(", ", $stmt->errorInfo());
        }
    }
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
        <input type="text" name="search_term" placeholder="Enter patient name or PR No" value="<?php echo htmlspecialchars($search_term); ?>" required>
        <button type="submit" name="search">Search</button>
    </form>
    <?php if (!empty($search_results)): ?>
    <h4>Search Results:</h4>
    <ul>
        <?php foreach ($search_results as $patient): ?>
            <li>
                <a href="patient_details.php?id=<?php echo htmlspecialchars($patient['id']); ?>">
                    <?php echo htmlspecialchars($patient['name']); ?>
                </a>,
                PR No: <?php echo htmlspecialchars($patient['id']); ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])): ?>
    <p>No results found for "<?php echo htmlspecialchars($search_term); ?>".</p>
<?php endif; ?>

    <a href="logout.php">Logout</a>
</body>
</html>
