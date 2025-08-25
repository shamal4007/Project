<?php
include '../user/include/db.php';
session_start();

if (!isset($_SESSION['doctor_id']) || !isset($_GET['id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

$doctorID = $_SESSION['doctor_id'];
$patientID = $_GET['id'];

// Fetch doctor information
$stmt = $pdo->prepare("SELECT FirstName, LastName FROM Doctors WHERE DoctorID = ?");
$stmt->execute([$doctorID]);
$doctor = $stmt->fetch();
$doctor_name = $doctor['FirstName'] . ' ' . $doctor['LastName'];

// Fetch patient details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$patientID]);
$patient = $stmt->fetch();

if (!$patient) {
    echo "Patient not found!";
    exit();
}

// Handle prescription submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_prescription'])) {
    $prescription_details = $_POST['prescription_details'];
    $recommendations = $_POST['recommendations'];
    $remarks = $_POST['remarks'];

    // Handle file upload
    $prescription_photo = '';
    if (isset($_FILES['prescription_photo']) && $_FILES['prescription_photo']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "uploads/"; // Set your target directory for uploads
        $target_file = $target_dir . basename($_FILES["prescription_photo"]["name"]);
        if (move_uploaded_file($_FILES["prescription_photo"]["tmp_name"], $target_file)) {
            $prescription_photo = $target_file; // Store the path of the uploaded file
        }
    }

    // Insert the prescription into the database
    $stmt = $pdo->prepare("INSERT INTO prescriptions (doctor_id, patient_id, doctor_name, prescription_details, recommendations, remarks, prescription_photo) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$doctorID, $patientID, $doctor_name, $prescription_details, $recommendations, $remarks, $prescription_photo])) {
        echo "<p>Prescription added successfully!</p>";
    } else {
        echo "<p>Error adding prescription.</p>";
    }
}

// Fetch patient's past prescriptions
$stmt = $pdo->prepare("SELECT p.id, p.prescription_details, p.recommendations, p.remarks, p.prescription_photo, p.created_at, d.FirstName, d.LastName 
                        FROM prescriptions p
                        JOIN Doctors d ON p.doctor_id = d.DoctorID
                        WHERE p.patient_id = ? 
                        ORDER BY p.created_at DESC");
$stmt->execute([$patientID]);
$prescriptions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Details</title>
</head>
<body>
    <h2>Patient Details</h2>
    <h3>Name: <?php echo htmlspecialchars($patient['name']); ?></h3>
    <p>PR No: <?php echo htmlspecialchars($patient['id']); ?></p>
    <p>Email: <?php echo htmlspecialchars($patient['email']); ?></p>
    <p>Phone: <?php echo htmlspecialchars($patient['phone']); ?></p>
    <!-- Add any other patient details you'd like to show -->

    <h4>Add Prescription</h4>
    <form method="POST" action="" enctype="multipart/form-data">
        <textarea name="prescription_details" placeholder="Enter prescription details" required></textarea>
        <br>
        <textarea name="recommendations" placeholder="Enter recommendations"></textarea>
        <br>
        <textarea name="remarks" placeholder="Enter remarks"></textarea>
        <br>
        <input type="file" name="prescription_photo" accept="image/*">
        <br>
        <button type="submit" name="add_prescription">Add Prescription</button>
    </form>

    <h4>Past Prescriptions</h4>
    <?php if (!empty($prescriptions)): ?>
        <ul>
            <?php foreach ($prescriptions as $prescription): ?>
                <li>
                    <strong>Prescription ID:</strong> <?php echo htmlspecialchars($prescription['id']); ?><br>
                    <strong>Details:</strong> <?php echo htmlspecialchars($prescription['prescription_details']); ?><br>
                    <strong>Recommendations:</strong> <?php echo htmlspecialchars($prescription['recommendations']); ?><br>
                    <strong>Remarks:</strong> <?php echo htmlspecialchars($prescription['remarks']); ?><br>
                    <strong>Doctor:</strong> <?php echo htmlspecialchars($prescription['FirstName'] . ' ' . $prescription['LastName']); ?><br>
                    <strong>Date:</strong> <?php echo htmlspecialchars(date('Y-m-d H:i:s', strtotime($prescription['created_at']))); ?><br>
                    <?php if (!empty($prescription['prescription_photo'])): ?>
                        <img src="<?php echo htmlspecialchars($prescription['prescription_photo']); ?>" alt="Prescription Photo" style="max-width: 200px;"/><br>
                    <?php endif; ?>
                </li>
                <hr>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No past prescriptions found.</p>
    <?php endif; ?>

    <a href="doctor_dashboard.php">Back to Dashboard</a>
</body>
</html>
