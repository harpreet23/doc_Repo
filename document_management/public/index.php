<?php
// public/index.php - Front Controller

// Ensure constants are defined before utils that might use them
require_once __DIR__ . '/../config/constants.php';

// Start a secure session
require_once __DIR__ . '/../src/utils.php';
startSecureSession();


require_once __DIR__ . '/../src/controllers/DocumentController.php';
require_once __DIR__ . '/../src/controllers/AuthController.php';

// Get the requested URL path
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = str_replace(BASE_URL, '', $requestUri); // Remove base URL if applicable

// Remove trailing slash for consistent routing
if ($requestUri !== '/' && substr($requestUri, -1) === '/') {
    $requestUri = substr($requestUri, 0, -1);
}

// Instantiate controllers
$documentController = new DocumentController();
$authController = new AuthController();

// Basic routing
switch ($requestUri) {
    case '':
    case 'home':
        // Default home page, now calls the home method in DocumentController
        $documentController->home();
        break;
    case 'login':
        $authController->login();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'captcha': // New route for CAPTCHA image
        $authController->generateCaptcha();
        break;
    case 'upload':
        $documentController->upload();
        break;
    case 'list':
        $documentController->listDocuments();
        break;
    case 'report':
        $documentController->report();
        break;
    case preg_match('/^download\/(\d+)$/', $requestUri, $matches) ? $requestUri : '':
        $documentController->download($matches[1]);
        break;
    case preg_match('/^delete\/(\d+)$/', $requestUri, $matches) ? $requestUri : '':
        $documentController->deleteDocument($matches[1]);
        break;
    default:
        // 404 Not Found
        header("HTTP/1.0 404 Not Found");
        echo "<h1>404 Not Found</h1>";
        echo "The page you requested was not found.";
        break;
}
?>
