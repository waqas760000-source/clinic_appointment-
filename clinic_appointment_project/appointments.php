<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle Cancellation (Delete)
if (isset($_GET['cancel_id'])) {
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['cancel_id'], $user_id]);
    $_SESSION['message'] = "Appointment cancelled successfully.";
    header("Location: appointments.php");
    exit;
}

// Handle Status Update / Confirm (for completeness, though Edit satisfies UPDATE)
if (isset($_GET['confirm_id'])) {
    $stmt = $pdo->prepare("UPDATE appointments SET status = 'confirmed' WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['confirm_id'], $user_id]);
    header("Location: appointments.php");
    exit;
}

$stmt = $pdo->prepare("SELECT a.*, d.name as doctor_name FROM appointments a JOIN doctors d ON a.doctor_id = d.id WHERE a.user_id = ? ORDER BY a.appointment_date DESC, a.appointment_time DESC");
$stmt->execute([$user_id]);
$appointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - City Clinic</title>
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
        <div class="hero" style="height: 300px; margin-bottom: 40px;">
            <img src="images/appointment-confirmation.jpg" alt="Manage Appointments" class="hero-img">
            <div class="hero-content" style="padding: 2rem;">
                <h2>Manage Your Care</h2>
            </div>
        </div>
        <div class="content-box">
            <h2>Your Appointment History</h2>
            
            <?php 
            if(isset($_SESSION['message'])) {
                echo "<div class='alert alert-success'>" . htmlspecialchars($_SESSION['message']) . "</div>";
                unset($_SESSION['message']);
            }
            ?>

            <?php if(empty($appointments)): ?>
                <div style="text-align: center; padding: 40px;">
                    <p style="color: #64748b; font-size: 1.1rem; margin-bottom: 20px;">You don't have any appointments yet.</p>
                    <a href="doctors.php" class="btn">Book an Appointment</a>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $app): ?>
                            <tr>
                                <td><strong style="color: var(--dark-color);">Dr. <?php echo htmlspecialchars($app['doctor_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($app['appointment_date']); ?></td>
                                <td><?php echo htmlspecialchars(date('h:i A', strtotime($app['appointment_time']))); ?></td>
                                <td>
                                    <?php 
                                    $statusClass = $app['status'] == 'confirmed' ? 'badge-confirmed' : 'badge-pending';
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst(htmlspecialchars($app['status'])); ?></span>
                                </td>
                                <td>
                                    <?php if($app['status'] == 'pending'): ?>
                                        <a href="edit_appointment.php?id=<?php echo $app['id']; ?>" class="btn btn-success" style="padding: 6px 12px; font-size: 0.85rem; margin-right: 5px;">Edit</a>
                                    <?php endif; ?>
                                    <a href="appointments.php?cancel_id=<?php echo $app['id']; ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.85rem;" onclick="return confirm('Are you sure you want to cancel this appointment?')">Cancel</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <footer>
        &copy; <?php echo date('Y'); ?> City Clinic Appointment System. All rights reserved.
    </footer>
    <script src="script.js"></script>
</body>
</html>
