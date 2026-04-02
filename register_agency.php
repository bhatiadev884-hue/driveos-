<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    redirect('../index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email is already registered. Or use another email.";
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'agency')");
            if ($stmt->execute([$name, $email, $hashed])) {
                setFlashMessage('success', 'Agency Registration successful! Please login.');
                redirect('login.php');
            } else {
                $error = "Something went wrong. Please try again.";
            }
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
                                <i class="fas fa-building fa-2x text-primary"></i>
                            </div>
                            <h2 class="fw-800 mb-1">Host Registration</h2>
                            <p class="text-muted">Start your rental business on DriveOS</p>
                        </div>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase" style="letter-spacing: 0.5px;">Business Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-briefcase text-muted"></i></span>
                                    <input type="text" name="name" class="form-control form-control-lg bg-light border-0" required placeholder="e.g. Premium Rentals" value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase" style="letter-spacing: 0.5px;">Business Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control form-control-lg bg-light border-0" required placeholder="contact@business.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Password</label>
                                    <input type="password" name="password" class="form-control form-control-lg bg-light border-0" required placeholder="••••••••">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Confirm</label>
                                    <input type="password" name="confirm_password" class="form-control form-control-lg bg-light border-0" required placeholder="••••••••">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 shadow-sm fw-bold mb-4">Register as Host</button>
                        </form>

                        <div class="d-flex align-items-center mb-4">
                            <hr class="flex-grow-1 opacity-10">
                            <span class="px-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 1px;">Or Sign Up With</span>
                            <hr class="flex-grow-1 opacity-10">
                        </div>

                        <div class="d-flex justify-content-center mb-5">
                            <div id="g_id_onload"
                                 data-client_id="YOUR_GOOGLE_CLIENT_ID_HERE"
                                 data-context="signup"
                                 data-ux_mode="popup"
                                 data-login_uri="<?= BASE_URL ?>auth/google_callback.php?role=agency"
                                 data-auto_prompt="false">
                            </div>
                            <div class="g_id_signin"
                                 data-type="standard"
                                 data-shape="pill"
                                 data-theme="outline"
                                 data-text="signup_with"
                                 data-size="large"
                                 data-logo_alignment="center">
                            </div>
                        </div>
                        <script src="https://accounts.google.com/gsi/client" async defer></script>
                        
                        <div class="mt-4 text-center">
                            <p class="text-muted mb-0">Already have an account? <a href="login.php" class="text-decoration-none fw-bold text-primary">Login here</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
