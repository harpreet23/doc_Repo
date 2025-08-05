<?php
// views/document/report.php
// This view displays a report of document details.
include __DIR__ . '/../layout/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card shadow-lg p-4">
            <div class="card-body">
                <h2 class="card-title text-center mb-4"><i class="fas fa-chart-bar me-2"></i>Document Reports</h2>

                <?php if (empty($documents)): ?>
                    <div class="alert alert-info text-center" role="alert">
                        No documents available for reporting.
                    </div>
                <?php else: ?>
                    <div class="mb-4">
                        <h4>Summary</h4>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Total Documents:
                                <span class="badge bg-primary rounded-pill"><?php echo count($documents); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Server Documents:
                                <span class="badge bg-info rounded-pill">
                                    <?php
                                    $serverDocs = 0;
                                    foreach ($documents as $doc) {
                                        if ($doc['document_type'] === 'Server') {
                                            $serverDocs++;
                                        }
                                    }
                                    echo $serverDocs;
                                    ?>
                                </span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Network Documents:
                                <span class="badge bg-secondary rounded-pill">
                                    <?php
                                    $networkDocs = 0;
                                    foreach ($documents as $doc) {
                                        if ($doc['document_type'] === 'Network') {
                                            $networkDocs++;
                                        }
                                    }
                                    echo $networkDocs;
                                    ?>
                                </span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Server Change Requests:
                                <span class="badge bg-success rounded-pill">
                                    <?php
                                    $serverCR = 0;
                                    foreach ($documents as $doc) {
                                        if ($doc['change_request_type'] === 'Server') {
                                            $serverCR++;
                                        }
                                    }
                                    echo $serverCR;
                                    ?>
                                </span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Network Change Requests:
                                <span class="badge bg-warning rounded-pill">
                                    <?php
                                    $networkCR = 0;
                                    foreach ($documents as $doc) {
                                        if ($doc['change_request_type'] === 'Network') {
                                            $networkCR++;
                                        }
                                    }
                                    echo $networkCR;
                                    ?>
                                </span>
                            </li>
                        </ul>
                    </div>

                    <h4>Detailed Report</h4>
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
                                    <th scope="col">Date of Request</th>
                                    <th scope="col">Date of Approval</th>
                                    <th scope="col">Date of Impl.</th>
                                    <th scope="col">Remarks</th>
                                    <th scope="col">Upload Date</th>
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

<?php include __DIR__ . '/../layout/footer.php'; ?>
