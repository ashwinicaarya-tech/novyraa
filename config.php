<?php
/**
 * Configuration File
 * Settings and environment variables
 */

// Application Settings
define('APP_NAME', 'Novyraa');
define('APP_VERSION', '2.0');
define('APP_ENVIRONMENT', 'development'); // development, production

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'novyraa');

// Application URLs
define('APP_URL', 'http://localhost/novyraa');
define('SITE_URL', APP_URL);

// Security Settings
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);

// File Upload Settings
define('UPLOAD_DIR', 'upload/');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);

// Email Configuration
define('MAIL_FROM', 'noreply@novyraa.com');
define('MAIL_FROM_NAME', 'Novyraa');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-password');

// API Keys (if needed)
define('STRIPE_API_KEY', '');
define('STRIPE_SECRET_KEY', '');
define('OPENAI_API_KEY', '');

// Pagination Settings
define('ITEMS_PER_PAGE', 20);

// Date/Time Format
define('DATE_FORMAT', 'F j, Y');
define('TIME_FORMAT', 'g:i A');
define('DATETIME_FORMAT', 'F j, Y g:i A');

// Error Reporting
if (APP_ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
    ini_set('display_errors', 0);
}

// Set default timezone
date_default_timezone_set('UTC');

