<?php
session_start();

// checks user id and block access if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Dashboard</title>
</head>
<body>

    <header>
    <h1>Jackson Kade Harpe Memorial Hospital</h1>
    </header>


<div class="container center-text" style="text-align:center;">

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>

    <p>Please choose an action:</p>

    <div class="card-container">

    <div class="card">
        <h3>Book Appointment</h3>
        <p>Schedule a new appointment with a doctor.</p>
        <a href="book_appointment.php">
            <button>Book</button>
        </a>
    </div>

    <div class="card">
        <h3>View Appointments</h3>
        <p>View or delete your existing appointments.</p>
        <a href="view_appointments.php">
            <button>View</button>
        </a>
    </div>

    <div class="card">
        <h3>Logout</h3>
        <p>End your session safely.</p>
        <a href="logout.php">
            <button>Logout</button>
        </a>
    </div>

</div>


</div>
</body>

</html>
