<?php
require 'config/db.php';
session_start();

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Make sure appointment ID exists
if (!isset($_GET['id'])) {
    header("Location: view_appointments.php");
    exit;
}

$appointment_id = $_GET['id'];
$patient_id = $_SESSION['user_id'];
$message = "";

// Fetch existing appointment (security check)
$stmt = $pdo->prepare(
    "SELECT appointment_datetime, reason
     FROM appointments
     WHERE id = ? AND patient_id = ?"
);
$stmt->execute([$appointment_id, $patient_id]);
$appointment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$appointment) {
    header("Location: view_appointments.php");
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date   = $_POST['date'];
    $time   = $_POST['time'];
    $reason = trim($_POST['reason']);

    if ($date && $time && $reason) {
        $datetime = $date . ' ' . $time;

        $update = $pdo->prepare(
            "UPDATE appointments
             SET appointment_datetime = ?, reason = ?
             WHERE id = ? AND patient_id = ?"
        );

        $update->execute([$datetime, $reason, $appointment_id, $patient_id]);

        header("Location: view_appointments.php");
        exit;
    } else {
        $message = "All fields are required.";
    }
}

// Split datetime for form
$dt = new DateTime($appointment['appointment_datetime']);
$date_value = $dt->format('Y-m-d');
$time_value = $dt->format('H:i');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Appointment</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>Edit Appointment</h1>
</header>

<div class="container">

<?php if ($message): ?>
    <p style="color:red;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">

    <label>Reason</label>
    <textarea name="reason" required><?php echo htmlspecialchars($appointment['reason']); ?></textarea>

    <label>Date</label>
    <input type="date" name="date" value="<?php echo $date_value; ?>" required>

    <label>Time</label>
    <input type="time" name="time" value="<?php echo $time_value; ?>" required>

    <br><br>
    <button type="submit">Update Appointment</button>
    <a href="view_appointments.php">Cancel</a>

</form>

</div>
</body>
</html>
