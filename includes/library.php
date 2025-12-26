<?php
/**
 * Library Functions
 * Contains reusable utility functions
 */

/**
 * Function to sanitize input data
 * @param string $data - Raw input data
 * @return string - Sanitized data
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Function to validate email format
 * @param string $email - Email address to validate
 * @return bool - True if valid, false otherwise
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Function to generate JWT token
 * @param int $user_id - User ID
 * @param string $email - User email
 * @param string $role - User role
 * @return string - JWT token
 */
function generate_jwt($user_id, $email, $role = 'user') {
    $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    $payload = json_encode([
        'user_id' => $user_id,
        'email' => $email,
        'role' => $role,
        'iat' => time(),
        'exp' => time() + (60 * 60 * 24) // 24 hours
    ]);
    
    $base64_header = base64_encode($header);
    $base64_payload = base64_encode($payload);
    $signature = hash_hmac('sha256', $base64_header . "." . $base64_payload, JWT_SECRET, true);
    $base64_signature = base64_encode($signature);
    
    return $base64_header . "." . $base64_payload . "." . $base64_signature;
}

/**
 * Function to verify JWT token
 * @param string $token - JWT token
 * @return array|false - Decoded payload or false if invalid
 */
function verify_jwt($token) {
    $token_parts = explode('.', $token);
    
    if (count($token_parts) !== 3) {
        return false;
    }
    
    list($header, $payload, $signature) = $token_parts;
    
    $valid_signature = base64_encode(
        hash_hmac('sha256', $header . "." . $payload, JWT_SECRET, true)
    );
    
    if ($signature !== $valid_signature) {
        return false;
    }
    
    $decoded_payload = json_decode(base64_decode($payload), true);
    
    if ($decoded_payload['exp'] < time()) {
        return false;
    }
    
    return $decoded_payload;
}

/**
 * Function to redirect to another page
 * @param string $url - URL to redirect to
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Function to format date
 * @param string $date - Date string
 * @return string - Formatted date
 */
function format_date($date) {
    return date('F j, Y', strtotime($date));
}

/**
 * Function to check if user is logged in
 * @return bool - True if logged in, false otherwise
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Function to check if user is admin
 * @return bool - True if admin, false otherwise
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Function to get JWT token from Authorization header
 * @return string|false - Token or false if not found
 */
function get_bearer_token() {
    $headers = getallheaders();
    
    if (isset($headers['Authorization'])) {
        $auth_header = $headers['Authorization'];
        
        if (preg_match('/Bearer\s+(.*)$/i', $auth_header, $matches)) {
            return $matches[1];
        }
    }
    
    return false;
}

/**
 * Function to authenticate API request using JWT
 * @return array|false - User data from token or false if invalid
 */
function authenticate_api_request() {
    $token = get_bearer_token();
    
    if (!$token) {
        return false;
    }
    
    return verify_jwt($token);
}
?>
