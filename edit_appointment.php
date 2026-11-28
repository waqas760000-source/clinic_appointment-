<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$app_id = $_GET['id'] ?? null;

if (!$app_id) {
    header("Location: appointments.php");
    exit;
}

// Fetch existing appointment details
$stmt = $pdo->prepare("SELECT a.*, d.name as doctor_name FROM appointments a JOIN doctors d ON a.doctor_id = d.id WHERE a.id = ? AND a.user_id = ? AND a.status = 'pending'");
$stmt->execute([$app_id, $user_id]);
$appointment = $stmt->fetch();

if (!$appointment) {
    $_SESSION['message'] = "Invalid appointment or cannot be edited.";
    header("Location: appointments.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $time = $_POST['time'];

    if (empty($date) || empty($time)) {
        $error = "Date and time are required.";
    } else {
        $stmt = $pdo->prepare("UPDATE appointments SET appointment_date = ?, appointment_time = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$date, $time, $app_id, $user_id]);
        $_SESSION['message'] = "Appointment updated successfully.";
        header("Location: appointments.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment - City Clinic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1><img src="images/clinic-logo.png" alt="Logo" class="logo-img"> City Clinic</h1></header>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php">Services</a>
        <a href="contact.php">Contact</a>
        <a href="doctors.php">Our Doctors</a>
        <a href="appointments.php">My Appointments</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <div class="content-box">
            <h2>Edit Appointment with Dr. <?php echo htmlspecialchars($appointment['doctor_name']); ?></h2>
            
            <?php if($error) echo "<div class='alert alert-error'>" . htmlspecialchars($error) . "</div>"; ?>
            
            <form name="bookForm" action="edit_appointment.php?id=<?php echo $app_id; ?>" method="post">
                <div class="form-group">
                    <label>Date:</label>
                    <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($appointment['appointment_date']); ?>">
                </div>
                <div class="form-group">
                    <label>Time:</label>
                    <input type="time" name="time" required value="<?php echo htmlspecialchars($appointment['appointment_time']); ?>">
                </div>
                <button type="submit" class="btn">Update Appointment</button>
            </form>
        </div>
    </div>
    <footer>
        &copy; <?php echo date('Y'); ?> City Clinic Appointment System. All rights reserved.
    </footer>
    <script src="script.js"></script>
</body>
</html>
