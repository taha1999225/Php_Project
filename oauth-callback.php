<?php
/**
 * OAuth 2.0 Callback Handler
 * Mock implementation for demonstration purposes
 */

session_start();

require_once 'config/database.php';
require_once 'includes/library.php';
require_once 'classes/Database.php';
require_once 'classes/User.php';

// In a real OAuth implementation, you would:
// 1. Receive authorization code from OAuth provider
// 2. Exchange code for access token
// 3. Fetch user information using the access token
// 4. Create or login user

// Mock OAuth user data (simulating response from Google/Facebook/etc.)
$mock_oauth_data = [
    'provider' => 'google',
    'oauth_id' => 'google_' . uniqid(),
    'email' => 'demo.user@gmail.com',
    'name' => 'Demo OAuth User',
    'access_token' => 'mock_token_' . bin2hex(random_bytes(16))
];

// Process OAuth login
$db = new Database();
$user = new User($db);

if ($user->loginWithOAuth(
    $mock_oauth_data['email'],
    $mock_oauth_data['name'],
    $mock_oauth_data['provider'],
    $mock_oauth_data['oauth_id'],
    $mock_oauth_data['access_token']
)) {
    // Set session variables
    $_SESSION['user_id'] = $user->getId();
    $_SESSION['user_name'] = $user->getName();
    $_SESSION['user_email'] = $user->getEmail();
    $_SESSION['role'] = $user->getRole();
    
    $db->close();
    
    // Redirect based on role
    if ($user->getRole() === 'admin') {
        redirect('admin/index.php');
    } else {
        redirect('dashboard.php');
    }
} else {
    $db->close();
    $_SESSION['error'] = 'OAuth authentication failed';
    redirect('login.php');
}
?>
