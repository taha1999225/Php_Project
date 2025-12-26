<?php
/**
 * User Dashboard
 * Displays user appointments and statistics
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
require_once 'classes/FileUploader.php';

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

// Create database connection and objects
$db = new Database();
$appointment_obj = new Appointment($db);
$file_uploader = new FileUploader($db);

// Get user's appointments
$appointments = $appointment_obj->getByUserId($user_id);

// Get user's uploaded files
$uploaded_files = $file_uploader->getFilesByUserId($user_id);

// Calculate statistics using arrays and loops
$total_appointments = count($appointments);
$pending_count = 0;
$approved_count = 0;
$rejected_count = 0;

// Using foreach loop to count statuses
foreach ($appointments as $apt) {
    // Using switch statement to categorize appointments
    switch ($apt['status']) {
        case 'pending':
            $pending_count++;
            break;
        case 'approved':
            $approved_count++;
            break;
        case 'rejected':
            $rejected_count++;
            break;
    }
}

$db->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Smart Appointment System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Smart Appointment Booking System</h1>
            <nav>
                <a href="index.php">Home</a>
                <!-- Show admin link if user is admin -->
                <?php if ($user_role === 'admin'): ?>
                    <a href="admin/index.php">Admin Dashboard</a>
                <?php endif; ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="appointment.php">Book Appointment</a>
                <a href="upload.php">Upload Document</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>
        
        <!-- Statistics Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="card">
                <h3>Total Appointments</h3>
                <p style="font-size: 36px; color: #2c3e50;"><?php echo $total_appointments; ?></p>
            </div>
            <div class="card">
                <h3>Pending</h3>
                <p style="font-size: 36px; color: #f39c12;"><?php echo $pending_count; ?></p>
            </div>
            <div class="card">
                <h3>Approved</h3>
                <p style="font-size: 36px; color: #27ae60;"><?php echo $approved_count; ?></p>
            </div>
            <div class="card">
                <h3>Rejected</h3>
                <p style="font-size: 36px; color: #e74c3c;"><?php echo $rejected_count; ?></p>
            </div>
        </div>
        
        <!-- Appointments List -->
        <div class="card">
            <h3>Your Appointments</h3>
            
            <?php if (empty($appointments)): ?>
                <p>You have no appointments yet.</p>
                <a href="appointment.php" class="btn">Book Your First Appointment</a>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Using foreach loop to display appointments
                        foreach ($appointments as $apt):
                            // Determine badge class using switch
                            switch ($apt['status']) {
                                case 'pending':
                                    $badge_class = 'badge-pending';
                                    break;
                                case 'approved':
                                    $badge_class = 'badge-approved';
                                    break;
                                case 'rejected':
                                    $badge_class = 'badge-rejected';
                                    break;
                                default:
                                    $badge_class = 'badge-pending';
                            }
                        ?>
                        <tr>
                            <td><?php echo format_date($apt['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars(substr($apt['reason'], 0, 50)) . '...'; ?></td>
                            <td>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo htmlspecialchars($apt['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($apt['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <!-- Uploaded Files -->
        <div class="card">
            <h3>Your Uploaded Files</h3>
            
            <?php if (empty($uploaded_files)): ?>
                <p>No files uploaded yet.</p>
                <a href="upload.php" class="btn">Upload a File</a>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Filename</th>
                            <th>Type</th>
                            <th>Size</th>
                            <th>Uploaded</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($uploaded_files as $file): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($file['original_filename']); ?></td>
                            <td><?php echo htmlspecialchars($file['file_type']); ?></td>
                            <td><?php echo round($file['file_size'] / 1024, 2); ?> KB</td>
                            <td><?php echo date('M j, Y', strtotime($file['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Smart Appointment Booking System. All rights reserved.</p>
    </footer>
</body>
</html>
