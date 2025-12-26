<?php
/**
 * File Upload Page
 * Handles document uploads with validation
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

require_once 'config/database.php';
require_once 'includes/library.php';
require_once 'classes/Database.php';
require_once 'classes/FileUploader.php';

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Handle file upload using $_FILES
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
    $db = new Database();
    $file_uploader = new FileUploader($db);
    
    // Upload file
    $result = $file_uploader->upload($_FILES['document'], $user_id);
    
    if ($result['success']) {
        $success_message = $result['message'];
    } else {
        $error_message = $result['message'];
    }
    
    $db->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Document - Smart Appointment System</title>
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
        <h2>Upload Supporting Document</h2>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="upload.php" enctype="multipart/form-data">
            <div class="form-group">
                <label for="document">Select Document (PDF, JPG, PNG):</label>
                <input type="file" id="document" name="document" 
                       accept=".pdf,.jpg,.jpeg,.png" required>
            </div>
            
            <div class="alert alert-info">
                <strong>File Requirements:</strong>
                <ul>
                    <li>Maximum file size: 5MB</li>
                    <li>Allowed formats: PDF, JPG, PNG</li>
                    <li>File will be validated for type and size</li>
                </ul>
            </div>
            
            <button type="submit">Upload Document</button>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </form>
    </main>

    <footer>
        <p>&copy; 2025 Smart Appointment Booking System. All rights reserved.</p>
    </footer>
</body>
</html>
