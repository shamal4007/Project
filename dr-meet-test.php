
<?php
include '../user/include/db.php';
session_start();
$conn = new mysqli($servername, $username, $password, $dbname);

if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

$doctorID = $_SESSION['doctor_id'];



// Assume $doctor_id is obtained from the session
$sql_notifications = "SELECT * FROM consultations WHERE doctor_id = '$doctorID' AND notification_status = 0";
$result = $conn->query($sql_notifications);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div>";
        echo "<p>Patient ID: " . $row['user_id'] . "</p>";
        echo "<p>Meeting Link: <a href='" . $row['meeting_link'] . "' target='_blank'>Join Meeting</a></p>";
        
        // Update notification status to 1
        $update_sql = "UPDATE consultations SET notification_status = 1 WHERE id = " . $row['id'];
        $conn->query($update_sql);
        
        echo "</div>";
    }
} else {
    echo "<p>No new consultations.</p>";
}
?>
