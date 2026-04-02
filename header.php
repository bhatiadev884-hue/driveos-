<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DriveOS - The Void Edition</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- GSAP for Smooth animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.9.1/gsap.min.js"></script>
    <!-- Custom Web Fonts (Outfit) -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=<?= time() . rand() ?>">
    <!-- Theme Management (Anti-flicker) -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('driveos-theme') || 'dark';
            if (savedTheme === 'light') document.documentElement.setAttribute('data-theme', 'light');
        })();
    </script>
    <script src="<?= BASE_URL ?>assets/js/theme.js"></script>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Toast Notification Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3 mt-5" style="z-index: 1055;">
        <div id="flash-toast" class="toast align-items-center border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-medium px-3 py-2 text-white" id="flash-toast-body">
                    <!-- Message dynamically rendered -->
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    <?php displayFlashMessage(); ?>

    <div class="main-wrapper">
        <?php require_once __DIR__ . '/navbar.php'; ?>
        <main class="content-area">
