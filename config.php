<?php
/**
 * Database Configuration File
 * Update these settings according to your MySQL setup
 */

// Database connection settings
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'attendance_system');

// Application settings
define('APP_NAME', 'Student Attendance Registration System');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/Attendance');

// Security settings
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// Email settings (for future use)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');

// File upload settings (for future use)
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf']);

// Debug settings
define('DEBUG_MODE', true);
define('LOG_ERRORS', true);

// Timezone
date_default_timezone_set('UTC');

// Error reporting (only in debug mode)
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
