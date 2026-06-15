<?php
/**
 * Login Page
 * Handles user authentication
 */

session_start();
require_once('include/common.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        setFlash('error', 'Email and password are required.');
        redirect('index.php');
    }
    
    $user = getUserByEmail($email);
    
    if ($user && verifyPassword($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        setFlash('success', 'Login successful! Welcome back.');
        redirect('dashboard.php');
    } else {
        setFlash('error', 'Invalid email or password.');
        redirect('index.php');
    }
}

redirect('index.php');
?>
