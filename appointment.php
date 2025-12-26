<?php
/**
 * Appointment Booking Page
 * Allows users to create new appointments
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

require_once 'config/database.php';
require_once 'includes/library.php';
require_once 'classes/Database.php';
require_once 'classes/Appointment.php';

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Variables for form
$appointment_date = '';
$reason = '';

// Handle form submission using $_POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_date = sanitize_input($_POST['appointment_date']);
    $reason = sanitize_input($_POST['reason']);
    
    // Validation using if/else
    if (empty($appointment_date)) {
        $error_message = 'Appointment date is required';
    } elseif (empty($reason)) {
        $error_message = 'Reason is required';
    } elseif (strtotime($appointment_date) < strtotime('today')) {
        $error_message = 'Appointment date cannot be in the past';
    } else {
        // Create appointment
        $db = new Database();
        $appointment = new Appointment($db);
        
        $appointment->setUserId($user_id);
        $appointment->setAppointmentDate($appointment_date);
        $appointment->setReason($reason);
        
        if ($appointment->create()) {
            $success_message = 'Appointment booked successfully! Status: Pending';
            // Clear form
            $appointment_date = '';
            $reason = '';
        } else {
            $error_message = 'Failed to book appointment';
        }
        
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Smart Appointment System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Smart Appointment Booking System</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="appointment.php">Book Appointment</a>
                <a href="upload.php">Upload Document</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Book New Appointment</h2>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="appointment.php">
            <div class="form-group">
                <label for="appointment_date">Appointment Date:</label>
                <input type="date" id="appointment_date" name="appointment_date" 
                       value="<?php echo htmlspecialchars($appointment_date); ?>" 
                       min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="reason">Reason for Appointment:</label>
                <textarea id="reason" name="reason" required><?php echo htmlspecialchars($reason); ?></textarea>
            </div>
            
            <button type="submit">Book Appointment</button>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </form>
        
        <div class="card" style="margin-top: 30px;">
            <h3>Appointment Status Guide</h3>
            <ul>
                <li><span class="badge badge-pending">Pending</span> - Your appointment is awaiting review</li>
                <li><span class="badge badge-approved">Approved</span> - Your appointment has been confirmed</li>
                <li><span class="badge badge-rejected">Rejected</span> - Your appointment could not be scheduled</li>
            </ul>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Smart Appointment Booking System. All rights reserved.</p>
    </footer>
</body>
</html>
