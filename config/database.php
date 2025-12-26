<?php
/**
 * Database Configuration
 * Contains database connection settings
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'appointments_system');

// OAuth Configuration (Google OAuth 2.0)
define('GOOGLE_CLIENT_ID', 'your-google-client-id-here');
define('GOOGLE_CLIENT_SECRET', 'your-google-client-secret-here');
define('GOOGLE_REDIRECT_URI', 'http://localhost/appointment-system/oauth-callback.php');

// JWT Secret Key (change this in production)
define('JWT_SECRET', 'your-secret-key-here-change-in-production');

// File upload settings
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_FILE_TYPES', ['application/pdf', 'image/jpeg', 'image/png']);
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
?>
