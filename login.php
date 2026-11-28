<?php
session_start();
require 'db_connect.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - City Clinic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1><img src="images/clinic-logo.png" alt="Logo" class="logo-img"> City Clinic</h1></header>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php">Services</a>
        <a href="contact.php">Contact</a>
        <a href="register.php">Register</a>
    </nav>
    <div class="container">
        <div class="content-box">
            <h2>User Login</h2>
            <p style="text-align: center; color: #64748b; margin-bottom: 20px;">Welcome back! Please login to your account.</p>
            
            <?php if($error) echo "<div class='alert alert-error'>" . htmlspecialchars($error) . "</div>"; ?>
            
            <form name="loginForm" action="login.php" method="post">
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn">Login</button>
            </form>
            <p style="text-align: center; margin-top: 20px;">Don't have an account? <a href="register.php" style="color: var(--primary);">Register here</a></p>
        </div>
    </div>
    <footer>
        &copy; <?php echo date('Y'); ?> City Clinic Appointment System. All rights reserved.
    </footer>
    <script src="script.js"></script>
</body>
</html>
