<?php
require 'config/db.php';
session_start();

// Block access if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle delete request
if (isset($_GET['delete'])) {
    $appointment_id = $_GET['delete'];

    $stmt = $pdo->prepare( //Delete
        "DELETE FROM appointments 
         WHERE id = ? AND patient_id = ?"
    );
    $stmt->execute([$appointment_id, $_SESSION['user_id']]);
}

// JOIN query to get appointments + doctor info
$stmt = $pdo->prepare(
    "SELECT 
        a.id,
        a.appointment_datetime,
        a.reason,
        d.doctor_name,
        d.specialty
     FROM appointments a
     JOIN doctors d ON a.doctor_id = d.id
     WHERE a.patient_id = ?
     ORDER BY a.appointment_datetime"
);

$stmt->execute([$_SESSION['user_id']]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>My Appointments</title>
</head>
<body>

    <header>
    <h1>Jackson Kade Harpe Memorial Hospital</h1>
    </header>

<div class="container center-text">
<h2>My Appointments</h2>

<?php if (count($appointments) === 0): ?>
    <p>No appointments found.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>Date & Time</th>
            <th>Doctor</th>
            <th>Specialty</th>
            <th>Reason</th>
            <th>Action</th>
        </tr>

        <?php foreach ($appointments as $appt): ?>
        <tr>
            <td><?php echo htmlspecialchars($appt['appointment_datetime']); ?></td>
            <td><?php echo htmlspecialchars($appt['doctor_name']); ?></td>
            <td><?php echo htmlspecialchars($appt['specialty']); ?></td>
            <td><?php echo htmlspecialchars($appt['reason']); ?></td>
            <td>
    <a href="edit_appointment.php?id=<?php echo $appt['id']; ?>"> 
        Edit
    </a>
    |
    <a href="view_appointments.php?delete=<?php echo $appt['id']; ?>"
       onclick="return confirm('Delete this appointment?');">
       Delete
    </a>
</td>

        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<br>
<a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
