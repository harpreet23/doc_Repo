<?php
// views/document/list.php
// This view displays a list of uploaded documents.
include __DIR__ . '/../layout/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card shadow-lg p-4">
            <div class="card-body">
                <h2 class="card-title text-center mb-4"><i class="fas fa-list me-2"></i>Uploaded Documents</h2>

                <?php
                // Display session messages (e.g., from delete operation)
                if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($_SESSION['message_type']); ?> alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($_SESSION['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                endif;
                ?>

                <?php if (empty($documents)): ?>
                    <div class="alert alert-info text-center" role="alert">
                        No documents uploaded yet. <a href="<?php echo BASE_URL; ?>upload">Upload one now!</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Doc Name</th>
                                    <th scope="col">Original Filename</th>
                                    <th scope="col">Doc Type</th>
                                    <th scope="col">CR Type</th>
                                    <th scope="col">Requester</th>
                                    <th scope="col">Subject</th>
                                    <th scope="col">Approved By</th>
                                    <th scope="col">Req Date</th>
                                    <th scope="col">Appr Date</th>
                                    <th scope="col">Impl Date</th>
                                    <th scope="col">Remarks</th>
                                    <th scope="col">Upload Date</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($documents as $index => $doc): ?>
                                    <tr>
                                        <th scope="row"><?php echo $index + 1; ?></th>
                                        <td><?php echo htmlspecialchars($doc['filename']); ?></td>
                                        <td><?php echo htmlspecialchars($doc['original_filename']); ?></td>
                                        <td><span class="badge bg-<?php echo ($doc['document_type'] == 'Server' ? 'primary' : 'info'); ?>"><?php echo htmlspecialchars($doc['document_type']); ?></span></td>
                                        <td><span class="badge bg-<?php echo ($doc['change_request_type'] == 'Server' ? 'success' : 'warning'); ?>"><?php echo htmlspecialchars($doc['change_request_type']); ?></span></td>
                                        <td><?php echo htmlspecialchars($doc['requester_name']); ?><br><small class="text-muted"><?php echo htmlspecialchars($doc['requester_email']); ?></small></td>
                                        <td><?php echo htmlspecialchars($doc['subject']); ?></td>
                                        <td><?php echo htmlspecialchars($doc['approved_by']); ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($doc['date_of_request'])); ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($doc['date_of_approval'])); ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($doc['date_of_implementation'])); ?></td>
                                        <td><?php echo nl2br(htmlspecialchars($doc['remarks'])); ?></td>
                                        <td><?php echo date('Y-m-d H:i:s', strtotime($doc['upload_date'])); ?></td>
                                        <td>
                                            <a href="<?php echo BASE_URL; ?>download/<?php echo $doc['id']; ?>" class="btn btn-sm btn-success me-2" title="Download">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="<?php echo $doc['id']; ?>" data-filename="<?php echo htmlspecialchars($doc['filename']); ?>" title="Delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete the document "<strong id="documentToDeleteName"></strong>"? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="confirmDeleteButton" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.delete-btn');
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
    const documentToDeleteName = document.getElementById('documentToDeleteName');
    const confirmDeleteButton = document.getElementById('confirmDeleteButton');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const docId = this.getAttribute('data-id');
            const docFilename = this.getAttribute('data-filename');
            documentToDeleteName.textContent = docFilename;
            confirmDeleteButton.href = `<?php echo BASE_URL; ?>delete/${docId}`;
            deleteModal.show();
        });
    });
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
