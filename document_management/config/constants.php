<?php
// config/constants.php

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Default XAMPP user
define('DB_PASS', '');     // Default XAMPP password
define('DB_NAME', 'document_management');

// Base URL for the application (adjust if your project is in a subfolder)
// Example: if your project is at http://localhost/document_management/, then define('BASE_URL', '/document_management/');
define('BASE_URL', '/document_management/'); // <-- THIS IS THE CRUCIAL LINE TO CHECK/CORRECT

// Upload directory paths
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('SERVER_UPLOAD_DIR', UPLOAD_DIR . 'Server/');
define('NETWORK_UPLOAD_DIR', UPLOAD_DIR . 'Network/');

// Allowed file types for upload
define('ALLOWED_FILE_TYPES', ['pdf', 'doc', 'docx', 'txt', 'jpg', 'jpeg', 'png']);

// Maximum file size in bytes (e.g., 5MB)
define('MAX_FILE_SIZE', 5 * 1024 * 1024);

// Session timeout in seconds (e.g., 30 minutes)
define('SESSION_TIMEOUT', 1800);

// Ensure upload directories exist
if (!is_dir(SERVER_UPLOAD_DIR)) {
    mkdir(SERVER_UPLOAD_DIR, 0777, true);
}
if (!is_dir(NETWORK_UPLOAD_DIR)) {
    mkdir(NETWORK_UPLOAD_DIR, 0777, true);
}
?>
