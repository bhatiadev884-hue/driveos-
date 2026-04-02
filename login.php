<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    $redirect = isCustomer() ? '../customer/dashboard.php' : '../agency/dashboard.php';
    redirect($redirect);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            
            setFlashMessage('success', 'Logged in successfully!');
            $redirect = isCustomer() ? '../customer/dashboard.php' : '../agency/dashboard.php';
            redirect($redirect);
        } else {
            $error = "Invalid email or password.";
        }
    }
}
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="auth-page-wrapper d-flex align-items-center justify-content-center py-5" style="min-height: 90vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 fade-in">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-5">
                        <div class="text-center mb-5">
                            <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle mb-4" style="width: 80px; height: 80px;">
                                <i class="fas fa-car-side fa-2x text-primary"></i>
                            </div>
                            <h2 class="fw-800 mb-1">Welcome Back</h2>
                            <p class="text-muted">Unlock your next premium journey</p>
                        </div>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase" style="letter-spacing: 0.5px;">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0" style="background: var(--secondary-color);"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control form-control-lg border-0" style="background: var(--secondary-color);" required placeholder="your@email.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase" style="letter-spacing: 0.5px;">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0" style="background: var(--secondary-color);"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control form-control-lg border-0" style="background: var(--secondary-color);" required placeholder="••••••••">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-accent btn-lg w-100 py-3 shadow-sm fw-bold mb-4">Login to DriveOS</button>
                        </form>

                        <div class="d-flex align-items-center mb-4">
                            <hr class="flex-grow-1 opacity-10">
                            <span class="px-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 1px;">Or Continue With</span>
                            <hr class="flex-grow-1 opacity-10">
                        </div>

                        <div class="d-flex justify-content-center mb-5">
                            <div id="g_id_onload"
                                 data-client_id="YOUR_GOOGLE_CLIENT_ID_HERE"
                                 data-context="signin"
                                 data-ux_mode="popup"
                                 data-login_uri="<?= BASE_URL ?>auth/google_callback.php?role=customer"
                                 data-auto_prompt="false">
                            </div>
                            <div class="g_id_signin"
                                 data-type="standard"
                                 data-shape="pill"
                                 data-theme="outline"
                                 data-text="continue_with"
                                 data-size="large"
                                 data-logo_alignment="center">
                            </div>
                        </div>
                        <script src="https://accounts.google.com/gsi/client" async defer></script>
                        
                        <div class="text-center p-4 rounded-4" style="background: var(--secondary-color);">
                            <p class="small text-muted mb-3 fw-bold text-uppercase" style="letter-spacing: 0.5px;">New to DriveOS?</p>
                            <div class="d-grid gap-2">
                                <a href="register_customer.php" class="btn btn-outline-primary rounded-pill py-2"><i class="fas fa-user-plus me-2"></i>Join as Customer</a>
                                <a href="register_agency.php" class="btn btn-outline-secondary rounded-pill py-2"><i class="fas fa-building me-2"></i>Join as Host</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
