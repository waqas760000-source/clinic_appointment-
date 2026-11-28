<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$doctor_id = $_GET['doctor_id'] ?? null;
if (!$doctor_id) {
    header("Location: doctors.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch();

if (!$doctor) {
    header("Location: doctors.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO appointments (user_id, doctor_id, appointment_date, appointment_time) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $doctor_id, $date, $time]);
    $_SESSION['message'] = "Appointment booked successfully.";
    header("Location: appointments.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - City Clinic</title>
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
            <h2>Book Appointment with Dr. <?php echo htmlspecialchars($doctor['name']); ?></h2>
            <p style="text-align: center; color: #64748b; margin-bottom: 20px;">Specialization: <?php echo htmlspecialchars($doctor['specialization']); ?></p>
            
            <form name="bookForm" action="book.php?doctor_id=<?php echo $doctor_id; ?>" method="post">
                <div class="form-group">
                    <label>Select Date:</label>
                    <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>Select Time:</label>
                    <input type="time" name="time" required>
                </div>
                <button type="submit" class="btn">Confirm Booking</button>
            </form>
        </div>
    </div>
    <footer>
        &copy; <?php echo date('Y'); ?> City Clinic Appointment System. All rights reserved.
    </footer>
    <script src="script.js"></script>
</body>
</html>
