<?php
/**
 * Logout Page
 * Destroys session and redirects to home
 */

session_start();

require_once 'includes/library.php';

// Destroy all session data
session_unset();
session_destroy();

// Redirect to homepage
redirect('index.php');
?>
