<?php
// views/document/upload.php
// This view displays the document upload form.
include __DIR__ . '/../layout/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg p-4">
            <div class="card-body">
                <h2 class="card-title text-center mb-4"><i class="fas fa-upload me-2"></i>Upload New Document</h2>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($message_type); ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; // $message can contain HTML from implode('<br>', $errors) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form id="uploadDocumentForm" action="<?php echo BASE_URL; ?>upload" method="POST" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                    <div class="mb-3">
                        <label for="filename" class="form-label">Document Name</label>
                        <input type="text" class="form-control" id="filename" name="filename" placeholder="Enter a descriptive name for the document" required>
                        <div id="filenameFeedback" class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="document_type" class="form-label">Primary Document Type</label>
                        <select class="form-select" id="document_type" name="document_type" required>
                            <option value="">-- Select Primary Document Type --</option>
                            <option value="Server">Server Document</option>
                            <option value="Network">Network Document</option>
                        </select>
                        <div id="documentTypeFeedback" class="invalid-feedback"></div>
                    </div>

                    <hr class="my-4">
                    <h4 class="mb-3">Change Request Details</h4>

                    <div class="mb-3">
                        <label for="change_request_type" class="form-label">Change Request Type</label>
                        <select class="form-select" id="change_request_type" name="change_request_type" required>
                            <option value="">-- Select Change Request Type --</option>
                            <option value="Server">Server</option>
                            <option value="Network">Network</option>
                        </select>
                        <div id="changeRequestTypeFeedback" class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="requester_name" class="form-label">Requester Name</label>
                        <input type="text" class="form-control" id="requester_name" name="requester_name" placeholder="Name of the person requesting the change" required>
                        <div id="requesterNameFeedback" class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="requester_email" class="form-label">Requester Email</label>
                        <input type="email" class="form-control" id="requester_email" name="requester_email" placeholder="Email of the person requesting the change" required>
                        <div id="requesterEmailFeedback" class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Brief subject of the change request" required>
                        <div id="subjectFeedback" class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="approved_by" class="form-label">Approved By</label>
                        <input type="text" class="form-control" id="approved_by" name="approved_by" placeholder="Name of the approver" required>
                        <div id="approvedByFeedback" class="invalid-feedback"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="date_of_request" class="form-label">Date of Request</label>
                            <input type="date" class="form-control" id="date_of_request" name="date_of_request" required>
                            <div id="dateOfRequestFeedback" class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="date_of_approval" class="form-label">Date of Approval</label>
                            <input type="date" class="form-control" id="date_of_approval" name="date_of_approval" required>
                            <div id="dateOfApprovalFeedback" class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="date_of_implementation" class="form-label">Date of Implementation</label>
                            <input type="date" class="form-control" id="date_of_implementation" name="date_of_implementation" required>
                            <div id="dateOfImplementationFeedback" class="invalid-feedback"></div>
                        </div>
                    </div>

                    <!-- Removed Link to BRD field -->

                    <div class="mb-4">
                        <label for="remarks" class="form-label">Remarks (Optional)</label>
                        <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Any additional notes or comments"></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="document_file" class="form-label">Select Document File</label>
                        <input type="file" class="form-control" id="document_file" name="document_file" required>
                        <div id="documentFileFeedback" class="invalid-feedback"></div>
                        <small class="form-text text-muted">Allowed types: PDF, DOC, DOCX, TXT, JPG, JPEG, PNG. Max size: 5MB.</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-cloud-upload-alt me-2"></i>Upload Document</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
