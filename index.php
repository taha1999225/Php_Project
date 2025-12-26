<?php
/**
 * Homepage - index.php
 * Shows different content based on login status
 */

// Start session
session_start();

// Include configuration and library
require_once 'config/database.php';
require_once 'includes/library.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Appointment Booking System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Smart Appointment Booking System</h1>
            <nav>
                <a href="index.php">Home</a>
                <?php
                // Conditional navigation based on login status
                if (is_logged_in()):
                ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="appointment.php">Book Appointment</a>
                    <a href="upload.php">Upload Document</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php
        // Using if/else to show different content based on login status
        if (is_logged_in()):
            // Content for logged-in users
            $user_name = $_SESSION['user_name'];
        ?>
            <h2>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h2>
            <div class="card">
                <h3>Quick Actions</h3>
                <p>Manage your appointments and documents from your dashboard.</p>
                <a href="dashboard.php" class="btn">Go to Dashboard</a>
                <a href="appointment.php" class="btn">Book New Appointment</a>
            </div>
            
            <div class="card">
                <h3>System Features</h3>
                <ul>
                    <li>Easy appointment booking</li>
                    <li>Real-time status tracking</li>
                    <li>Secure document uploads</li>
                    <li>User-friendly interface</li>
                </ul>
            </div>
        <?php else: ?>
            <!-- Content for guests -->
            <h2>Welcome to Smart Appointment Booking System</h2>
            <div class="card">
                <h3>Get Started</h3>
                <p>Book appointments easily and manage them online. Please login or register to continue.</p>
                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="btn btn-secondary">Register</a>
            </div>
            
            <div class="card">
                <h3>Why Choose Us?</h3>
                <ul>
                    <li>Simple and intuitive interface</li>
                    <li>Secure authentication system</li>
                    <li>Real-time appointment status updates</li>
                    <li>Document upload capability</li>
                    <li>Mobile-friendly design</li>
                </ul>
            </div>
            
            <div class="card">
                <h3>How It Works</h3>
                <ol>
                    <li>Register for a free account</li>
                    <li>Book your appointment with details</li>
                    <li>Upload supporting documents if needed</li>
                    <li>Track your appointment status</li>
                </ol>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2025 Smart Appointment Booking System. All rights reserved.</p>
    </footer>
</body>
</html>
