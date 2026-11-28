<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - City Clinic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><img src="images/clinic-logo.png" alt="Logo" class="logo-img"> City Clinic</h1>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php" class="active">Services</a>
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
        <div class="content-box">
            <h2>Our Premium Services</h2>
            <p style="text-align: center; color: #64748b; margin-bottom: 40px; font-size: 1.1rem;">We offer a wide range of medical services to cater to your healthcare needs.</p>
            
            <div class="feature-row">
                <div class="feature-img-container">
                    <img src="images/patient-registration.jpg" alt="Seamless Registration" class="feature-img" onerror="this.src='images/appointment-booking.jpg'">
                </div>
                <div class="feature-text">
                    <h3 style="color: var(--primary-color); margin-bottom: 15px; font-size: 1.8rem;">Seamless Patient Onboarding</h3>
                    <p>Gone are the days of waiting in long queues to fill out paperwork. Our online patient registration system allows you to create an account, manage your profile, and securely store your medical history from the comfort of your home.</p>
                    <p>Experience a smooth and efficient onboarding process that gets you the care you need, faster.</p>
                </div>
            </div>

            <div class="feature-row" style="flex-direction: row-reverse;">
                <div class="feature-img-container">
                    <img src="images/reception-waiting-area.jpg" alt="Comfortable Environment" class="feature-img" onerror="this.src='images/pharmacy-medicine.jpg'">
                </div>
                <div class="feature-text">
                    <h3 style="color: var(--primary-color); margin-bottom: 15px; font-size: 1.8rem;">Comfortable Environment</h3>
                    <p>We believe that healing begins the moment you step into our clinic. Our waiting areas are designed to be tranquil, comfortable, and welcoming.</p>
                    <p>Enjoy our modern facilities, complimentary refreshments, and a serene atmosphere while you wait for your scheduled appointment.</p>
                </div>
            </div>

            <div class="feature-row">
                <div class="feature-img-container">
                    <img src="images/admin-dashboard.jpg" alt="Advanced Appointment Management" class="feature-img" onerror="this.src='images/doctor-consultation.jpg'">
                </div>
                <div class="feature-text">
                    <h3 style="color: var(--primary-color); margin-bottom: 15px; font-size: 1.8rem;">Advanced Appointment Management</h3>
                    <p>Our robust backend system ensures that your appointments are scheduled efficiently. You have full control to book, view, edit, or cancel your appointments online.</p>
                    <p>Our doctors and staff use advanced dashboard tools to prepare for your visit, ensuring you receive the most effective and personalized medical consultation.</p>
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
