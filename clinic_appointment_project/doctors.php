<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM doctors");
$doctors = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Doctors - City Clinic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1><img src="images/clinic-logo.png" alt="Logo" class="logo-img"> City Clinic</h1></header>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php">Services</a>
        <a href="contact.php">Contact</a>
        <a href="doctors.php" class="active">Our Doctors</a>
        <a href="appointments.php">My Appointments</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <div class="content-box">
            <h2>Our Medical Specialists</h2>
            <p style="text-align: center; color: #64748b; margin-bottom: 30px;">Meet our team of experienced and dedicated doctors ready to provide you with the best care.</p>
            
            <div class="doctors-grid">
                <?php foreach ($doctors as $index => $doctor): 
                    // Use different default doctor images based on index, or fallback to a general one
                    $img_num = ($index % 3) + 1;
                    $image_src = "images/doctor-{$img_num}.jpg";
                ?>
                <div class="doctor-card">
                    <img src="<?php echo $image_src; ?>" alt="Dr. <?php echo htmlspecialchars($doctor['name']); ?>" class="doctor-img" onerror="this.src='images/doctor-1.jpg'">
                    <div class="doctor-info">
                        <h3 class="doctor-name"><?php echo htmlspecialchars($doctor['name']); ?></h3>
                        <div class="doctor-spec"><?php echo htmlspecialchars($doctor['specialization']); ?></div>
                        <div class="doctor-avail">🕒 <?php echo htmlspecialchars($doctor['availability']); ?></div>
                        <a href="book.php?doctor_id=<?php echo $doctor['id']; ?>" class="btn">Book Appointment</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <footer>
        &copy; <?php echo date('Y'); ?> City Clinic Appointment System. All rights reserved.
    </footer>
    <script src="script.js"></script>
</body>
</html>
