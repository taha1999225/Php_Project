<?php
/**
 * Login Page
 * Handles user authentication with session management
 */

session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        redirect('admin/index.php');
    } else {
        redirect('dashboard.php');
    }
}

require_once 'config/database.php';
require_once 'includes/library.php';
require_once 'classes/Database.php';
require_once 'classes/User.php';

// Variables for form
$email = '';
$error_message = '';

// Check if form is submitted using $_POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($email) || empty($password)) {
        $error_message = 'Please fill in all fields';
    } else {
        $db = new Database();
        $user = new User($db);
        
        // Attempt login
        if ($user->login($email, $password)) {
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_name'] = $user->getName();
            $_SESSION['user_email'] = $user->getEmail();
            $_SESSION['role'] = $user->getRole();
            
            if ($user->getRole() === 'admin') {
                redirect('admin/index.php');
            } else {
                redirect('dashboard.php');
            }
        } else {
            $error_message = 'Invalid email or password';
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
    <title>Login - Smart Appointment System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Smart Appointment Booking System</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Login to Your Account</h2>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit">Login</button>
            <a href="register.php" class="btn btn-secondary">Create New Account</a>
        </form>
        
        <!-- Removed Google OAuth section to keep it simple -->
    </main>

    <footer>
        <p>&copy; 2025 Smart Appointment Booking System. All rights reserved.</p>
    </footer>
</body>
</html>
