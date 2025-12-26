<?php
/**
 * Registration Page
 * Handles user registration with validation
 */

session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

require_once 'config/database.php';
require_once 'includes/library.php';
require_once 'classes/Database.php';
require_once 'classes/User.php';

// Variables to store form data and errors
$name = $email = $password = $confirm_password = '';
$errors = [];
$success_message = '';

// Check if form is submitted using $_POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation using if/elseif/else
    if (empty($name)) {
        $errors[] = 'Name is required';
    } elseif (strlen($name) < 3) {
        $errors[] = 'Name must be at least 3 characters';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!validate_email($email)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }
    
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }
    
    // If no errors, proceed with registration
    if (empty($errors)) {
        $db = new Database();
        $user = new User($db);
        
        // Attempt to register user
        if ($user->register($name, $email, $password)) {
            $success_message = 'Registration successful! You can now login.';
            // Clear form fields
            $name = $email = $password = $confirm_password = '';
        } else {
            $errors[] = 'Email already exists or registration failed';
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
    <title>Register - Smart Appointment System</title>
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
        <h2>Register New Account</h2>
        
        <?php
        // Display success message
        if (!empty($success_message)):
        ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
            <a href="login.php" class="btn">Go to Login</a>
        <?php endif; ?>
        
        <?php
        // Display errors using foreach loop
        if (!empty($errors)):
        ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo htmlspecialchars($name); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            
            <button type="submit">Register</button>
            <a href="login.php" class="btn btn-secondary">Already have an account?</a>
        </form>
    </main>

    <footer>
        <p>&copy; 2025 Smart Appointment Booking System. All rights reserved.</p>
    </footer>
</body>
</html>
