<?php
// src/controllers/DocumentController.php

require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../utils.php';
require_once __DIR__ . '/../../config/constants.php';

class DocumentController {
    private $documentModel;

    public function __construct() {
        $this->documentModel = new Document();
    }

    /**
     * Displays the main home page with a document summary.
     */
    public function home() {
        if (!isAuthenticated()) {
            redirect(BASE_URL . 'login');
        }
        $summary = $this->documentModel->getDocumentSummary();
        include __DIR__ . '/../../views/home/index.php'; // New home page view
    }

    /**
     * Displays the document upload form and handles file uploads.
     */
    public function upload() {
        if (!isAuthenticated()) {
            redirect(BASE_URL . 'login');
        }

        $message = '';
        $message_type = ''; // 'success' or 'danger'

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate CSRF token
            if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
                $message = 'Invalid CSRF token.';
                $message_type = 'danger';
            } else {
                $filename = sanitizeInput($_POST['filename'] ?? '');
                $documentType = sanitizeInput($_POST['document_type'] ?? '');
                $file = $_FILES['document_file'] ?? null;

                // New fields from the form
                $changeRequestType = sanitizeInput($_POST['change_request_type'] ?? '');
                $requesterName = sanitizeInput($_POST['requester_name'] ?? '');
                $requesterEmail = sanitizeInput($_POST['requester_email'] ?? '');
                $subject = sanitizeInput($_POST['subject'] ?? '');
                $approvedBy = sanitizeInput($_POST['approved_by'] ?? '');
                $dateOfRequest = sanitizeInput($_POST['date_of_request'] ?? '');
                $dateOfApproval = sanitizeInput($_POST['date_of_approval'] ?? '');
                $dateOfImplementation = sanitizeInput($_POST['date_of_implementation'] ?? '');
                // $linkToBrd = sanitizeInput($_POST['link_to_brd'] ?? ''); // Removed
                $remarks = sanitizeInput($_POST['remarks'] ?? '');

                // Server-side validation for existing fields
                $errors = [];
                if (empty($filename)) {
                    $errors[] = 'Document name is required.';
                }
                if (!in_array($documentType, ['Server', 'Network'])) {
                    $errors[] = 'Invalid document type selected.';
                }
                if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
                    $errors[] = 'No file uploaded.';
                } else {
                    $fileValidation = validateUploadedFile($file, ALLOWED_FILE_TYPES, MAX_FILE_SIZE);
                    if (!$fileValidation['success']) {
                        $errors[] = $fileValidation['message'];
                    }
                }

                // Server-side validation for new fields
                if (!in_array($changeRequestType, ['Server', 'Network'])) {
                    $errors[] = 'Invalid Change Request Type selected.';
                }
                if (empty($requesterName)) {
                    $errors[] = 'Requester Name is required.';
                }
                if (empty($requesterEmail) || !filter_var($requesterEmail, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Valid Requester Email is required.';
                }
                if (empty($subject)) {
                    $errors[] = 'Subject is required.';
                }
                if (empty($approvedBy)) {
                    $errors[] = 'Approved By is required.';
                }
                if (empty($dateOfRequest) || !strtotime($dateOfRequest)) {
                    $errors[] = 'Valid Date of Request is required.';
                }
                if (empty($dateOfApproval) || !strtotime($dateOfApproval)) {
                    $errors[] = 'Valid Date of Approval is required.';
                }
                if (empty($dateOfImplementation) || !strtotime($dateOfImplementation)) {
                    $errors[] = 'Valid Date of Implementation is required.';
                }
                // link_to_brd validation removed
                // remarks can be optional, so no 'empty' check needed unless specified.

                if (empty($errors)) {
                    $uploadDir = ($documentType === 'Server') ? SERVER_UPLOAD_DIR : NETWORK_UPLOAD_DIR;
                    $originalFilename = basename($file['name']);
                    $uniqueFilename = uniqid() . '_' . $originalFilename; // Prevent overwriting
                    $targetFilePath = $uploadDir . $uniqueFilename;

                    if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
                        if ($this->documentModel->create(
                            $filename, $originalFilename, $documentType, $targetFilePath,
                            $changeRequestType, $requesterName, $requesterEmail, $subject,
                            $approvedBy, $dateOfRequest, $dateOfApproval, $dateOfImplementation,
                            $remarks
                        )) {
                            $message = 'Document uploaded successfully!';
                            $message_type = 'success';
                        } else {
                            // If database insertion fails, try to delete the uploaded file
                            if (file_exists($targetFilePath)) {
                                unlink($targetFilePath);
                            }
                            $message = 'Failed to save document details to database.';
                            $message_type = 'danger';
                        }
                    } else {
                        $message = 'Failed to upload file to server. Check directory permissions.';
                        $message_type = 'danger';
                    }
                } else {
                    $message = implode('<br>', $errors);
                    $message_type = 'danger';
                }
            }
        }
        // Generate a new CSRF token for the form
        $csrf_token = generateCsrfToken();
        include __DIR__ . '/../../views/document/upload.php';
    }

    /**
     * Displays a list of all uploaded documents, with optional filtering by type.
     */
    public function listDocuments() {
        if (!isAuthenticated()) {
            redirect(BASE_URL . 'login');
        }

        $documentTypeFilter = sanitizeInput($_GET['type'] ?? ''); // Get filter from URL

        if (in_array($documentTypeFilter, ['Server', 'Network'])) {
            $documents = $this->documentModel->getAllByType($documentTypeFilter);
        } else {
            $documents = $this->documentModel->getAll(); // No valid filter, get all
        }
        
        include __DIR__ . '/../../views/document/list.php';
    }

    /**
     * Handles downloading a specific document.
     * @param int $id The ID of the document to download.
     */
    public function download($id) {
        if (!isAuthenticated()) {
            redirect(BASE_URL . 'login');
        }

        $document = $this->documentModel->getById($id);

        if ($document && file_exists($document['file_path'])) {
            $filePath = $document['file_path'];
            $originalFilename = $document['original_filename'];

            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($originalFilename) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);
            exit();
        } else {
            $_SESSION['message'] = 'Document not found or file does not exist.';
            $_SESSION['message_type'] = 'danger';
            redirect(BASE_URL . 'list');
        }
    }

    /**
     * Handles deleting a specific document.
     * @param int $id The ID of the document to delete.
     */
    public function deleteDocument($id) {
        if (!isAuthenticated()) {
            redirect(BASE_URL . 'login');
        }

        $document = $this->documentModel->getById($id);
        if ($document) {
            // Delete file from server
            if (file_exists($document['file_path'])) {
                if (unlink($document['file_path'])) {
                    // Delete record from database
                    if ($this->documentModel->delete($id)) {
                        $_SESSION['message'] = 'Document deleted successfully.';
                        $_SESSION['message_type'] = 'success';
                    } else {
                        $_SESSION['message'] = 'Failed to delete document record from database.';
                        $_SESSION['message_type'] = 'danger';
                    }
                } else {
                    $_SESSION['message'] = 'Failed to delete file from server. Check permissions.';
                    $_SESSION['message_type'] = 'danger';
                }
            } else {
                // File not found on server, still try to delete from DB
                if ($this->documentModel->delete($id)) {
                    $_SESSION['message'] = 'File not found on server, but document record deleted from database.';
                    $_SESSION['message_type'] = 'warning';
                } else {
                    $_SESSION['message'] = 'Document file not found, and failed to delete record from database.';
                    $_SESSION['message_type'] = 'danger';
                }
            }
        } else {
            $_SESSION['message'] = 'Document not found.';
            $_SESSION['message_type'] = 'danger';
        }
        redirect(BASE_URL . 'list');
    }

    /**
     * Displays a report of document details.
     */
    public function report() {
        if (!isAuthenticated()) {
            redirect(BASE_URL . 'login');
        }
        $documents = $this->documentModel->getAll(); // Re-use getAll for simplicity
        include __DIR__ . '/../../views/document/report.php';
    }
}
?>
