<?php
/**
 * Admin Dashboard
 * Back office for managing appointments and users
 */

session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '../config/database.php';
require_once '../includes/library.php';
require_once '../classes/Database.php';
require_once '../classes/Appointment.php';
require_once '../classes/User.php';

$user_name = $_SESSION['user_name'];

// Create database connection
$db = new Database();
$appointment_obj = new Appointment($db);
$user_obj = new User($db);

// Get all appointments
$all_appointments = $appointment_obj->getAll();

// Get all users
$all_users = $user_obj->getAllUsers();

// Calculate statistics
$total_appointments = count($all_appointments);
$total_users = count($all_users);
$pending_count = 0;
$approved_count = 0;
$rejected_count = 0;

// Using foreach loop to count appointment statuses
foreach ($all_appointments as $apt) {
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
    <title>Admin Dashboard - Smart Appointment System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Admin Dashboard - Smart Appointment System</h1>
            <nav>
                <a href="index.php">Admin Dashboard</a>
                <a href="appointments.php">Manage Appointments</a>
                <a href="users.php">Manage Users</a>
                <a href="../dashboard.php">User View</a>
                <a href="../logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Welcome, Admin <?php echo htmlspecialchars($user_name); ?>!</h2>
        
        <!-- Statistics Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="card">
                <h3>Total Users</h3>
                <p style="font-size: 36px; color: #3498db;"><?php echo $total_users; ?></p>
            </div>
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
        </div>
        
        <!-- Quick Actions -->
        <div class="card">
            <h3>Quick Actions</h3>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="appointments.php" class="btn">Manage All Appointments</a>
                <a href="appointments.php?filter=pending" class="btn btn-warning">Review Pending (<?php echo $pending_count; ?>)</a>
                <a href="users.php" class="btn btn-secondary">Manage Users</a>
            </div>
        </div>
        
        <!-- Recent Appointments -->
        <div class="card">
            <h3>Recent Appointments</h3>
            
            <?php if (empty($all_appointments)): ?>
                <p>No appointments yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Date</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Display only first 10 appointments using for loop
                        $display_count = min(10, count($all_appointments));
                        for ($i = 0; $i < $display_count; $i++):
                            $apt = $all_appointments[$i];
                            
                            // Determine badge class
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
                            <td><?php echo $apt['id']; ?></td>
                            <td><?php echo htmlspecialchars($apt['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($apt['user_email']); ?></td>
                            <td><?php echo format_date($apt['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars(substr($apt['reason'], 0, 40)) . '...'; ?></td>
                            <td>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo htmlspecialchars($apt['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="appointments.php?view=<?php echo $apt['id']; ?>" class="btn-small">View</a>
                            </td>
                        </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
                
                <?php if (count($all_appointments) > 10): ?>
                    <p style="margin-top: 15px;">
                        <a href="appointments.php">View All Appointments</a>
                    </p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Smart Appointment Booking System. All rights reserved.</p>
    </footer>
</body>
</html>
