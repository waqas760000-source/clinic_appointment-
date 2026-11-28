<?php
require 'db_connect.php';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email) VALUES (?, ?, ?, ?)");
    try {
        $stmt->execute([$username, $password, $full_name, $email]);
        $message = "Registration successful! <a href='login.php' style='color: var(--primary-dark); font-weight: bold;'>Login here</a>";
    } catch (Exception $e) {
        $error = "Error: Username or email might already exist.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - City Clinic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1><img src="images/clinic-logo.png" alt="Logo" class="logo-img"> City Clinic</h1></header>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php">Services</a>
        <a href="contact.php">Contact</a>
        <a href="login.php">Login</a>
    </nav>
    <div class="container">
        <div class="content-box">
            <h2>Create an Account</h2>
            <p style="text-align: center; color: #64748b; margin-bottom: 20px;">Join us to easily manage your clinic appointments.</p>
            
            <?php if($message) echo "<div class='alert alert-success'>" . $message . "</div>"; ?>
            <?php if($error) echo "<div class='alert alert-error'>" . htmlspecialchars($error) . "</div>"; ?>
            
            <form name="regForm" action="register.php" method="post">
                <div class="form-group">
                    <label>Full Name:</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn">Register</button>
            </form>
            <p style="text-align: center; margin-top: 20px;">Already have an account? <a href="login.php" style="color: var(--primary);">Login here</a></p>
        </div>
    </div>
    <footer>
        &copy; <?php echo date('Y'); ?> City Clinic Appointment System. All rights reserved.
    </footer>
    <script src="script.js"></script>
</body>
</html>
