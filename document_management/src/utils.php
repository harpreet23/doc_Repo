<?php
// src/utils.php

/**
 * Sanitizes input data to prevent XSS.
 * @param string $data The input string to sanitize.
 * @return string The sanitized string.
 */
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Generates a CSRF token.
 * @return string The CSRF token.
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validates a CSRF token.
 * @param string $token The token to validate.
 * @return bool True if the token is valid, false otherwise.
 */
function validateCsrfToken($token) {
    if (empty($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

/**
 * Redirects to a specified URL.
 * @param string $url The URL to redirect to.
 */
function redirect($url) {
    header('Location: ' . $url);
    exit();
}

/**
 * Checks if the user is authenticated.
 * @return bool True if authenticated, false otherwise.
 */
function isAuthenticated() {
    return isset($_SESSION['user_id']);
}

/**
 * Destroys the current session.
 */
function destroySession() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * Validates an uploaded file.
 * @param array $file The $_FILES array entry for the file.
 * @param array $allowedTypes Array of allowed file extensions (e.g., ['pdf', 'doc']).
 * @param int $maxSize Maximum allowed file size in bytes.
 * @return array An array with 'success' (bool) and 'message' (string).
 */
function validateUploadedFile($file, $allowedTypes, $maxSize) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error: ' . $file['error']];
    }

    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExtension, $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed types: ' . implode(', ', $allowedTypes)];
    }

    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File size exceeds the maximum limit of ' . ($maxSize / (1024 * 1024)) . 'MB.'];
    }

    // Basic MIME type check (can be spoofed, but adds a layer)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    // More robust MIME type checking could be implemented here
    // For simplicity, we'll rely on extension for now, but be aware of limitations.
    // Example: if (strpos($mimeType, 'image/') !== 0 && strpos($mimeType, 'application/pdf') === false) { ... }

    return ['success' => true, 'message' => 'File is valid.'];
}

/**
 * Starts a secure session.
 */
function startSecureSession() {
    // Set session cookie parameters for security
    session_set_cookie_params([
        'lifetime' => SESSION_TIMEOUT,
        'path' => '/',
        'domain' => '', // Set your domain here for production
        'secure' => true, // Only send cookie over HTTPS
        'httponly' => true, // Prevent JavaScript access to cookie
        'samesite' => 'Lax' // Protect against CSRF
    ]);

    session_start();

    // Regenerate session ID to prevent session fixation attacks
    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }

    // Set session expiration time
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        destroySession();
        redirect(BASE_URL . 'login'); // Redirect to login after timeout
    }
    $_SESSION['last_activity'] = time(); // Update last activity time
}
?>
