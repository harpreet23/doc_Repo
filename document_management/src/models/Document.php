<?php
// src/models/Document.php

require_once __DIR__ . '/../../config/database.php';

class Document {
    private $conn;
    private $table_name = "documents";

    public function __construct() {
        $this->conn = getDbConnection();
    }

    /**
     * Adds a new document record to the database with all new fields.
     * @param string $filename The user-provided name for the document.
     * @param string $originalFilename The original name of the uploaded file.
     * @param string $documentType The primary type of document ('Server' or 'Network').
     * @param string $filePath The full path to the stored file on the server.
     * @param string $changeRequestType The type of change request ('Server' or 'Network').
     * @param string $requesterName The name of the requester.
     * @param string $requesterEmail The email of the requester.
     * @param string $subject The subject of the change request.
     * @param string $approvedBy The person who approved the request.
     * @param string $dateOfRequest The date of the request (YYYY-MM-DD).
     * @param string $dateOfApproval The date of approval (YYYY-MM-DD).
     * @param string $dateOfImplementation The date of implementation (YYYY-MM-DD).
     * @param string $remarks Any additional remarks.
     * @return bool True on success, false on failure.
     */
    public function create(
        $filename, $originalFilename, $documentType, $filePath,
        $changeRequestType, $requesterName, $requesterEmail, $subject,
        $approvedBy, $dateOfRequest, $dateOfApproval, $dateOfImplementation,
        $remarks
    ) {
        $query = "INSERT INTO " . $this->table_name . " (
                    filename, original_filename, document_type, file_path,
                    change_request_type, requester_name, requester_email, subject,
                    approved_by, date_of_request, date_of_approval, date_of_implementation,
                    remarks
                  ) VALUES (
                    :filename, :original_filename, :document_type, :file_path,
                    :change_request_type, :requester_name, :requester_email, :subject,
                    :approved_by, :date_of_request, :date_of_approval, :date_of_implementation,
                    :remarks
                  )";

        $stmt = $this->conn->prepare($query);

        // Sanitize data before binding
        $filename = htmlspecialchars(strip_tags($filename));
        $originalFilename = htmlspecialchars(strip_tags($originalFilename));
        $documentType = htmlspecialchars(strip_tags($documentType));
        $filePath = htmlspecialchars(strip_tags($filePath));
        $changeRequestType = htmlspecialchars(strip_tags($changeRequestType));
        $requesterName = htmlspecialchars(strip_tags($requesterName));
        $requesterEmail = htmlspecialchars(strip_tags($requesterEmail));
        $subject = htmlspecialchars(strip_tags($subject));
        $approvedBy = htmlspecialchars(strip_tags($approvedBy));
        $dateOfRequest = htmlspecialchars(strip_tags($dateOfRequest));
        $dateOfApproval = htmlspecialchars(strip_tags($dateOfApproval));
        $dateOfImplementation = htmlspecialchars(strip_tags($dateOfImplementation));
        $remarks = htmlspecialchars(strip_tags($remarks));

        $stmt->bindParam(':filename', $filename);
        $stmt->bindParam(':original_filename', $originalFilename);
        $stmt->bindParam(':document_type', $documentType);
        $stmt->bindParam(':file_path', $filePath);
        $stmt->bindParam(':change_request_type', $changeRequestType);
        $stmt->bindParam(':requester_name', $requesterName);
        $stmt->bindParam(':requester_email', $requesterEmail);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':approved_by', $approvedBy);
        $stmt->bindParam(':date_of_request', $dateOfRequest);
        $stmt->bindParam(':date_of_approval', $dateOfApproval);
        $stmt->bindParam(':date_of_implementation', $dateOfImplementation);
        $stmt->bindParam(':remarks', $remarks);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Fetches all document records from the database with updated fields.
     * @return array An array of document records.
     */
    public function getAll() {
        $query = "SELECT id, filename, original_filename, document_type, file_path, upload_date,
                         change_request_type, requester_name, requester_email, subject,
                         approved_by, date_of_request, date_of_approval, date_of_implementation,
                         remarks
                  FROM " . $this->table_name . " ORDER BY upload_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Fetches documents filtered by type with updated fields.
     * @param string $type The document type to filter by ('Server' or 'Network').
     * @return array An array of document records matching the type.
     */
    public function getAllByType($type) {
        $query = "SELECT id, filename, original_filename, document_type, file_path, upload_date,
                         change_request_type, requester_name, requester_email, subject,
                         approved_by, date_of_request, date_of_approval, date_of_implementation,
                         remarks
                  FROM " . $this->table_name . " WHERE document_type = :document_type ORDER BY upload_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':document_type', $type);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Fetches a single document record by its ID with updated fields.
     * @param int $id The ID of the document.
     * @return array|false Document data if found, false otherwise.
     */
    public function getById($id) {
        $query = "SELECT id, filename, original_filename, document_type, file_path, upload_date,
                         change_request_type, requester_name, requester_email, subject,
                         approved_by, date_of_request, date_of_approval, date_of_implementation,
                         remarks
                  FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Deletes a document record from the database.
     * @param int $id The ID of the document to delete.
     * @return bool True on success, false on failure.
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Gets a summary of document counts by type.
     * @return array An associative array with total, server, and network document counts.
     */
    public function getDocumentSummary() {
        $summary = [
            'total' => 0,
            'server' => 0,
            'network' => 0
        ];

        $query = "SELECT document_type, COUNT(*) as count FROM " . $this->table_name . " GROUP BY document_type";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($results as $row) {
            $summary['total'] += $row['count'];
            if ($row['document_type'] === 'Server') {
                $summary['server'] = $row['count'];
            } elseif ($row['document_type'] === 'Network') {
                $summary['network'] = $row['count'];
            }
        }
        return $summary;
    }
}
?>
