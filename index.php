<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Clinic - Healthcare Excellence</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><img src="images/clinic-logo.png" alt="Logo" class="logo-img"> City Clinic</h1>
    </header>
    <nav>
        <a href="index.php" class="active">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php">Services</a>
        <a href="contact.php">Contact</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="doctors.php">Our Doctors</a>
            <a href="appointments.php">My Appointments</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
    <div class="container">
        <div class="hero">
            <img src="images/hero-banner.jpg" alt="City Clinic Exterior" class="hero-img" onerror="this.src='images/clinic-exterior.jpg'">
            <div class="hero-content">
                <h2>Your Health is Our Priority</h2>
                <p>Welcome to our online clinic appointment system. We provide top-notch healthcare services with a team of experienced and caring doctors.</p>
                <br>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="doctors.php" class="btn">Book an Appointment Now</a>
                <?php else: ?>
                    <a href="register.php" class="btn">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="content-box">
            <h2>Why Choose Us?</h2>
            <div class="info-cards">
                <div class="info-card">
                    <img src="images/doctor-consultation.jpg" alt="Expert Doctors" onerror="this.src='images/doctor-1.jpg'">
                    <h3>Expert Doctors</h3>
                    <p>Highly qualified medical professionals at your service.</p>
                </div>
                <div class="info-card">
                    <img src="images/appointment-booking.jpg" alt="Easy Booking" onerror="this.src='images/patient-registration.jpg'">
                    <h3>Easy Booking</h3>
                    <p>Schedule your appointments online in just a few clicks.</p>
                </div>
                <div class="info-card">
                    <img src="images/pharmacy-medicine.jpg" alt="Quality Care" onerror="this.src='images/reception-waiting-area.jpg'">
                    <h3>Quality Care</h3>
                    <p>State-of-the-art facilities and compassionate care.</p>
                </div>
            </div>
        </div>
    </div>
    <footer>
        &copy; <?php echo date('Y'); ?> City Clinic Appointment System. All rights reserved.
    </footer>
    <script src="script.js"></script>
</body>
</html>
