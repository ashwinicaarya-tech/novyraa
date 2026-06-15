<?php
/**
 * Signup Page
 * Handles user registration
 */

session_start();
require_once('include/common.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        setFlash('error', 'All fields are required.');
        redirect('index.php');
    }
    
    if (!validateEmail($email)) {
        setFlash('error', 'Invalid email address.');
        redirect('index.php');
    }
    
    if ($password !== $confirm_password) {
        setFlash('error', 'Passwords do not match.');
        redirect('index.php');
    }
    
    if (strlen($password) < 8) {
        setFlash('error', 'Password must be at least 8 characters long.');
        redirect('index.php');
    }
    
    $existing_user = getUserByEmail($email);
    if ($existing_user) {
        setFlash('error', 'Email already registered.');
        redirect('index.php');
    }
    
    if (insertUser($name, $email, $password)) {
        setFlash('success', 'Account created successfully! Please login.');
        redirect('index.php');
    } else {
        setFlash('error', 'Error creating account. Please try again.');
        redirect('index.php');
    }
}

redirect('index.php');
?>
