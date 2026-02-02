<?php
require 'config/db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if ($email && $pass) {

        $stmt = $pdo->prepare(//SELECT patient ID
            "SELECT id, full_name, password_hash 
             FROM users
             WHERE email = ?"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass, $user['password_hash'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id']; //stores user id in SESSION
            $_SESSION['name']    = $user['full_name'];

            header("Location: dashboard.php"); //send to dashboard
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "All fields required.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Login</title>
</head>
<body>
    
    <header>
    <h1>Jackson Kade Harpe Memorial Hospital</h1>
    </header>

<div class="container center-text">
<h2>Login</h2>

<?php if ($error): ?>
<p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<p>
    Don’t have an account?
    <a href="register.php">Create one</a>
</p>
</div>
</body>
</html>
