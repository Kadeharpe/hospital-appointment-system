<?php
require 'config/db.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') { //Check if form has been submitted
    $name  = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if ($name && $email && $pass) {

        // Hash password
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        try { //Insert into users table
            $stmt = $pdo->prepare(
                "INSERT INTO users (full_name, email, password_hash)
                 VALUES (?, ?, ?)"
            );
            $stmt->execute([$name, $email, $hash]);

            header("Location: login.php");//Direct to login page
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "Email already registered.";
            } else {
                $message = "Error creating account.";
            }
        }
    } else {
        $message = "All fields required.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Create Account</title>
</head>
<body>

    <header>
    <h1>Jackson Kade Harpe Memorial Hospital</h1>
    </header>

    <div class="container center-text">
<h2>Create Account</h2>

<?php if ($message): ?>
<p style="color:red;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Full Name</label><br>
    <input type="text" name="full_name" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
