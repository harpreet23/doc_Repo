<?php
// views/home/index.php
// This is the new home page with a summary report and interactive elements.
include __DIR__ . '/../layout/header.php';
?>

<div class="row justify-content-center text-center mb-5">
    <div class="col-md-10">
        <h1 class="display-4 fw-bold text-primary mb-3">Welcome to Your Document Management System</h1>
        <p class="lead text-muted">Efficiently manage, store, and access your documents with ease.</p>
    </div>
</div>

<div class="row justify-content-center mb-5">
    <div class="col-md-10">
        <div class="card shadow-lg p-4">
            <div class="card-body">
                <h3 class="card-title text-center mb-4"><i class="fas fa-chart-pie me-2"></i>Document Overview</h3>
                <div class="row text-center g-4">
                    <div class="col-md-4">
                        <a href="<?php echo BASE_URL; ?>list" class="card-link-box">
                            <div class="card h-100 shadow-sm hover-grow">
                                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                    <i class="fas fa-folder-open fa-3x text-info mb-3"></i>
                                    <h4 class="card-title">Total Documents</h4>
                                    <p class="card-text display-5 fw-bold text-info"><?php echo $summary['total']; ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="<?php echo BASE_URL; ?>list?type=Server" class="card-link-box">
                            <div class="card h-100 shadow-sm hover-grow">
                                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                    <i class="fas fa-server fa-3x text-success mb-3"></i>
                                    <h4 class="card-title">Server Documents</h4>
                                    <p class="card-text display-5 fw-bold text-success"><?php echo $summary['server']; ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="<?php echo BASE_URL; ?>list?type=Network" class="card-link-box">
                            <div class="card h-100 shadow-sm hover-grow">
                                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                    <i class="fas fa-network-wired fa-3x text-warning mb-3"></i>
                                    <h4 class="card-title">Network Documents</h4>
                                    <p class="card-text display-5 fw-bold text-warning"><?php echo $summary['network']; ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center text-center">
    <div class="col-md-10">
        <h3 class="mb-4">Quick Actions</h3>
        <div class="d-grid gap-3 d-md-flex justify-content-center">
            <a href="<?php echo BASE_URL; ?>upload" class="btn btn-primary btn-lg hover-shadow">
                <i class="fas fa-cloud-upload-alt me-2"></i>Upload New Document
            </a>
            <a href="<?php echo BASE_URL; ?>list" class="btn btn-secondary btn-lg hover-shadow">
                <i class="fas fa-list me-2"></i>View All Documents
            </a>
            <a href="<?php echo BASE_URL; ?>report" class="btn btn-info btn-lg hover-shadow">
                <i class="fas fa-chart-bar me-2"></i>Detailed Reports
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
