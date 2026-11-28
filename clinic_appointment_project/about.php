<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - City Clinic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><img src="images/clinic-logo.png" alt="Logo" class="logo-img"> City Clinic</h1>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php" class="active">About Us</a>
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
        <div class="content-box">
            <h2>About City Clinic</h2>
            
            <div class="feature-row">
                <div class="feature-img-container">
                    <img src="images/clinic-exterior.jpg" alt="Clinic Exterior" class="feature-img" onerror="this.src='https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'">
                </div>
                <div class="feature-text">
                    <h3 style="color: var(--primary-color); margin-bottom: 15px; font-size: 1.8rem;">A Legacy of Care</h3>
                    <p>Established with a mission to bring world-class healthcare to our community, City Clinic has been a beacon of hope and healing. Our state-of-the-art facility is designed to provide you with the utmost comfort and the highest standards of medical care.</p>
                    <p>We believe in a patient-first approach, ensuring that every individual who walks through our doors receives personalized, compassionate attention from our dedicated staff.</p>
                </div>
            </div>

            <div class="feature-row" style="flex-direction: row-reverse;">
                <div class="feature-img-container">
                    <img src="images/nurse-profile.jpg" alt="Our Dedicated Staff" class="feature-img" onerror="this.src='images/doctor-1.jpg'">
                </div>
                <div class="feature-text">
                    <h3 style="color: var(--primary-color); margin-bottom: 15px; font-size: 1.8rem;">Our Professional Team</h3>
                    <p>Our team consists of highly qualified doctors, compassionate nurses, and dedicated support staff who work tirelessly to ensure your well-being. We constantly invest in our team's education to bring you the latest in medical science.</p>
                    <p>From the moment you register with us, our staff is here to guide you through your healthcare journey seamlessly.</p>
                </div>
            </div>

            <div class="feature-row">
                <div class="feature-img-container">
                    <img src="images/contact-support.jpg" alt="Contact Support" class="feature-img" onerror="this.src='images/doctor-consultation.jpg'">
                </div>
                <div class="feature-text">
                    <h3 style="color: var(--primary-color); margin-bottom: 15px; font-size: 1.8rem;">24/7 Dedicated Support</h3>
                    <p>We believe that healthcare extends beyond the clinic. Our contact support team is always available to answer your queries, assist you with appointment scheduling, and provide guidance when you need it most.</p>
                    <p>Whether you need to modify an appointment or have a general health inquiry, we are here for you.</p>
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
