<?php
/**
 * Logout Page
 * Handles user logout
 */

session_start();
require_once('include/common.php');

// Destroy session
session_destroy();

// Redirect to home
setFlash('success', 'You have been logged out successfully.');
redirect('index.php');
?>
