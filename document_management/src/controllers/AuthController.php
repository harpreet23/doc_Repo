<?php
// src/controllers/AuthController.php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../utils.php';
require_once __DIR__ . '/../../config/constants.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Generates a simple CAPTCHA image and stores the value in the session.
     */
    public function generateCaptcha() {
        // Generate random CAPTCHA text
        $captcha_text = substr(md5(uniqid(mt_rand(), true)), 0, 6); // 6-character alphanumeric CAPTCHA
        $_SESSION['captcha'] = $captcha_text;

        // Set image headers
        header('Content-type: image/jpeg');

        // Create image
        $image = imagecreate(120, 40);
        $bg_color = imagecolorallocate($image, 255, 255, 255); // White background
        $text_color = imagecolorallocate($image, 0, 0, 0);   // Black text
        $line_color = imagecolorallocate($image, 150, 150, 150); // Grey lines

        // Add some random lines
        for ($i = 0; $i < 5; $i++) {
            imageline($image, 0, rand() % 40, 120, rand() % 40, $line_color);
        }

        // Add CAPTCHA text
        imagestring($image, 5, 30, 12, $captcha_text, $text_color);

        // Output image
        imagejpeg($image);
        imagedestroy($image);
        exit(); // Important to exit after image output
    }

    /**
     * Displays the login form and handles login attempts.
     */
    public function login() {
        // If already authenticated, redirect to home
        if (isAuthenticated()) {
            redirect(BASE_URL);
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate CSRF token
            if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
                $error = 'Invalid CSRF token.';
            } else {
                $username = sanitizeInput($_POST['username'] ?? '');
                $password = $_POST['password'] ?? '';
                $captcha_input = sanitizeInput(strtolower($_POST['captcha'] ?? '')); // Convert to lowercase for case-insensitivity
                $stored_captcha = strtolower($_SESSION['captcha'] ?? '');

                // Validate CAPTCHA
                if (empty($captcha_input) || $captcha_input !== $stored_captcha) {
                    $error = 'Invalid CAPTCHA. Please try again.';
                    // Regenerate CAPTCHA on failure for security
                    unset($_SESSION['captcha']);
                } elseif (empty($username) || empty($password)) {
                    $error = 'Username and password are required.';
                } else {
                    $user = $this->userModel->findByUsername($username);

                    if ($user && password_verify($password, $user['password'])) {
                        // Authentication successful
                        session_regenerate_id(true); // Prevent session fixation
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['last_activity'] = time(); // Set last activity for session timeout

                        // Clear CAPTCHA after successful login
                        unset($_SESSION['captcha']);
                        redirect(BASE_URL); // Redirect to home page
                    } else {
                        $error = 'Invalid username or password.';
                        // Regenerate CAPTCHA on failure for security
                        unset($_SESSION['captcha']);
                    }
                }
            }
        }
        // Generate a new CSRF token for the form
        $csrf_token = generateCsrfToken();
        // Include the login view
        include __DIR__ . '/../../views/auth/login.php';
    }

    /**
     * Logs out the user.
     */
    public function logout() {
        destroySession();
        redirect(BASE_URL . 'login');
    }
}
?>
