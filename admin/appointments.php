<?php
/**
 * Admin Appointments Management
 * Approve or reject appointments
 */

session_start();

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '../config/database.php';
require_once '../includes/library.php';
require_once '../classes/Database.php';
require_once '../classes/Appointment.php';

$db = new Database();
$appointment_obj = new Appointment($db);

$message = '';
$message_type = '';

// Handle appointment status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_id']) && isset($_POST['action'])) {
    $appointment_id = (int)$_POST['appointment_id'];
    $action = $_POST['action'];
    
    // Validate action using if-else
    if ($action === 'approve') {
        $status = 'approved';
    } elseif ($action === 'reject') {
        $status = 'rejected';
    } else {
        $status = 'pending';
    }
    
    if ($appointment_obj->updateStatus($appointment_id, $status)) {
        $message = "Appointment #{$appointment_id} has been {$status}!";
        $message_type = 'success';
    } else {
        $message = "Failed to update appointment status.";
        $message_type = 'error';
    }
}

// Get filter from $_GET
$filter = isset($_GET['filter']) ? sanitize_input($_GET['filter']) : 'all';

// Get all appointments
$all_appointments = $appointment_obj->getAll();

// Filter appointments based on status
$filtered_appointments = [];

if ($filter === 'all') {
    $filtered_appointments = $all_appointments;
} else {
    // Using foreach to filter appointments
    foreach ($all_appointments as $apt) {
        if ($apt['status'] === $filter) {
            $filtered_appointments[] = $apt;
        }
    }
}

$db->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Manage Appointments</h1>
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
        <h2>All Appointments</h2>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <!-- Filter Buttons -->
        <div style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="appointments.php?filter=all" 
               class="btn <?php echo $filter === 'all' ? 'btn-primary' : 'btn-secondary'; ?>">
                All Appointments
            </a>
            <a href="appointments.php?filter=pending" 
               class="btn <?php echo $filter === 'pending' ? 'btn-warning' : 'btn-secondary'; ?>">
                Pending
            </a>
            <a href="appointments.php?filter=approved" 
               class="btn <?php echo $filter === 'approved' ? '' : 'btn-secondary'; ?>">
                Approved
            </a>
            <a href="appointments.php?filter=rejected" 
               class="btn <?php echo $filter === 'rejected' ? 'btn-danger' : 'btn-secondary'; ?>">
                Rejected
            </a>
        </div>
        
        <div class="card">
            <?php if (empty($filtered_appointments)): ?>
                <p>No appointments found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Appointment Date</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filtered_appointments as $apt): 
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
                            <td><?php echo $apt['id']; ?></td>
                            <td><?php echo htmlspecialchars($apt['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($apt['user_email']); ?></td>
                            <td><?php echo format_date($apt['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars(substr($apt['reason'], 0, 50)); ?></td>
                            <td>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo htmlspecialchars($apt['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($apt['status'] === 'pending'): ?>
                                    <form method="POST" style="display: inline-block; margin-right: 5px;">
                                        <input type="hidden" name="appointment_id" value="<?php echo $apt['id']; ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="btn-small btn-approve">Approve</button>
                                    </form>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="appointment_id" value="<?php echo $apt['id']; ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="btn-small btn-reject">Reject</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: #95a5a6;">No action needed</span>
                                <?php endif; ?>
                            </td>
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
