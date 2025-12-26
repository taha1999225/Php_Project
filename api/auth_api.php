<?php
/**
 * Authentication API
 * Handles login and returns JWT token
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/database.php';
require_once '../includes/library.php';
require_once '../classes/Database.php';
require_once '../classes/User.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Check if OAuth or regular login
if (isset($input['oauth_provider'])) {
    // OAuth 2.0 Login
    if (!isset($input['email']) || !isset($input['name']) || !isset($input['oauth_id']) || !isset($input['oauth_token'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing OAuth credentials']);
        exit;
    }
    
    $email = sanitize_input($input['email']);
    $name = sanitize_input($input['name']);
    $provider = sanitize_input($input['oauth_provider']);
    $oauth_id = sanitize_input($input['oauth_id']);
    $oauth_token = $input['oauth_token'];
    
    $db = new Database();
    $user = new User($db);
    
    if ($user->loginWithOAuth($email, $name, $provider, $oauth_id, $oauth_token)) {
        // Generate JWT token
        $token = generate_jwt($user->getId(), $user->getEmail(), $user->getRole());
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'OAuth login successful',
            'token' => $token,
            'user' => [
                'id' => $user->getId(),
                'name' => $user->getName(),
                'email' => $user->getEmail(),
                'role' => $user->getRole()
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'OAuth authentication failed']);
    }
    
    $db->close();
    exit;
}

// Regular Email/Password Login
// Validate input
if (!isset($input['email']) || !isset($input['password'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email and password required']);
    exit;
}

$email = sanitize_input($input['email']);
$password = $input['password'];

// Attempt authentication
$db = new Database();
$user = new User($db);

if ($user->login($email, $password)) {
    // Generate JWT token
    $token = generate_jwt($user->getId(), $user->getEmail(), $user->getRole());
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'token' => $token,
        'user' => [
            'id' => $user->getId(),
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'role' => $user->getRole()
        ]
    ]);
} else {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid credentials'
    ]);
}

$db->close();
?>
