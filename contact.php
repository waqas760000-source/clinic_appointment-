<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - City Clinic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1><img src="images/clinic-logo.png" alt="Logo" class="logo-img"> City Clinic</h1></header>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php">Services</a>
        <a href="contact.php" class="active">Contact</a>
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
        <div class="hero" style="height: 300px; margin-bottom: 40px;">
            <img src="images/contact-support.jpg" alt="Contact Us" class="hero-img" onerror="this.src='images/clinic-exterior.jpg'">
            <div class="hero-content" style="padding: 2rem;">
                <h2>Get in Touch</h2>
            </div>
        </div>
        <div class="content-box">
            <h2>Contact Us</h2>
            <div class="feature-row">
                <div class="feature-text" style="flex: 1; min-width: 300px;">
                    <h3 style="color: var(--primary); margin-bottom: 15px;">We're Here to Help</h3>
                    <p>Have a question or need assistance? Our support team is available 24/7. Reach out to us via phone, email, or visit our clinic.</p>
                    <ul style="list-style: none; padding: 0; line-height: 2;">
                        <li><strong>📍 Address:</strong> 123 Health Avenue, Medical District, City, 10001</li>
                        <li><strong>📞 Phone:</strong> (555) 123-4567</li>
                        <li><strong>✉️ Email:</strong> support@cityclinic.com</li>
                    </ul>
                </div>
                <div style="flex: 1; min-width: 300px;">
                    <form onsubmit="event.preventDefault(); alert('Thank you for reaching out! We will get back to you soon.'); this.reset();">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn" style="width: 100%;">Send Message</button>
                    </form>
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
