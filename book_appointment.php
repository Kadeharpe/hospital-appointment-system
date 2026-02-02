<?php
require 'config/db.php';
session_start();

// Block access if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = $_POST['doctor_id'];
    $reason    = trim($_POST['reason']);
    $date      = $_POST['date'];
    $time      = $_POST['time'];

    if ($doctor_id && $reason && $date && $time) {

        $datetime = $date . ' ' . $time;

        $stmt = $pdo->prepare( //insert info into appointments
            "INSERT INTO appointments (patient_id, doctor_id, reason, appointment_datetime)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $_SESSION['user_id'],
            $doctor_id,
            $reason,
            $datetime
        ]);

        $message = "Appointment booked successfully!";
    } else {
        $message = "All fields are required.";
    }
}

// Get doctors for dropdown
$doctors = $pdo->query("SELECT id, doctor_name, specialty FROM doctors")
               ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Book Appointment</title>
</head>
<body>
    
    <header>
    <h1>Jackson Kade Harpe Memorial Hospital</h1>
    </header>

<div class="container center-text">
<h2>Book an Appointment</h2>

<?php if ($message): ?>
<p style="color:green;"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="POST">

    <label>Reason for Visit</label><br>
    <textarea name="reason" required></textarea><br><br>

    <label>Select Doctor</label><br>
    <select name="doctor_id" required>
        <option value="">-- Choose Doctor --</option>
        <?php foreach ($doctors as $doc): ?>
            <option value="<?php echo $doc['id']; ?>">
                <?php echo $doc['doctor_name'] . " (" . $doc['specialty'] . ")"; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Date</label><br>
    <input type="date" name="date" required><br><br>

    <label>Time</label><br>
    <input type="time" name="time" required><br><br>

    <button type="submit">Book Appointment</button>

</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
