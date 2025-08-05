<?php
// views/auth/login.php
// This view displays the login form.
include __DIR__ . '/../layout/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg p-4">
            <div class="card-body">
                <h2 class="card-title text-center mb-4"><i class="fas fa-sign-in-alt me-2"></i>Login to DMS</h2>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form id="loginForm" action="<?php echo BASE_URL; ?>login" method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required autocomplete="username">
                        <div id="usernameFeedback" class="invalid-feedback"></div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                        <div id="passwordFeedback" class="invalid-feedback"></div>
                    </div>

                    <div class="mb-4">
                        <label for="captcha" class="form-label">Enter CAPTCHA</label>
                        <div class="input-group">
                            <img src="<?php echo BASE_URL; ?>captcha" alt="CAPTCHA Image" id="captchaImage" class="rounded me-2" style="height: 40px; border: 1px solid #ddd;">
                            <input type="text" class="form-control" id="captcha" name="captcha" placeholder="Enter text from image" required autocomplete="off">
                            <button type="button" class="btn btn-outline-secondary" id="refreshCaptchaBtn" title="Refresh CAPTCHA">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <div id="captchaFeedback" class="invalid-feedback w-100"></div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-unlock-alt me-2"></i>Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const refreshCaptchaBtn = document.getElementById('refreshCaptchaBtn');
    const captchaImage = document.getElementById('captchaImage');

    if (refreshCaptchaBtn && captchaImage) {
        refreshCaptchaBtn.addEventListener('click', function() {
            // Append a timestamp to the URL to force the browser to reload the image
            captchaImage.src = '<?php echo BASE_URL; ?>captcha?' + new Date().getTime();
        });
    }
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
