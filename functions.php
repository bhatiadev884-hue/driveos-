<?php
// includes/functions.php

$session_path = __DIR__ . '/../sessions';
if (!is_dir($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);
session_start();

// Dynamically define BASE_URL for robust deployment
if (!defined('BASE_URL')) {
    $doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $dir = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $base_path = str_replace($doc_root, '', $dir);
    
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    define('BASE_URL', rtrim($protocol . '://' . $_SERVER['HTTP_HOST'] . $base_path, '/') . '/');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isCustomer() {
    return isLoggedIn() && $_SESSION['role'] === 'customer';
}

function isAgency() {
    return isLoggedIn() && $_SESSION['role'] === 'agency';
}

function redirect($url) {
    if (!headers_sent()) {
        header("Location: " . $url);
        exit;
    } else {
        echo "<script>window.location.href='{$url}';</script>";
        exit;
    }
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function setFlashMessage($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function displayFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'] === 'success' ? 'success' : 'danger';
        $message = $_SESSION['flash']['message'];
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var toastElList = [].slice.call(document.querySelectorAll('.toast'));
                var toastList = toastElList.map(function(toastEl) {
                    return new bootstrap.Toast(toastEl, {delay: 4000});
                });
                document.getElementById('flash-toast-body').innerText = '{$message}';
                var alertToast = document.getElementById('flash-toast');
                alertToast.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-warning', 'text-bg-info');
                alertToast.classList.add('text-bg-{$type}');
                if (toastList.length > 0) {
                    toastList[0].show();
                }
            });
        </script>";
        unset($_SESSION['flash']);
    }
}

// Security: Prevent direct access to functions.php
if(basename($_SERVER['PHP_SELF']) == 'functions.php'){
    die('Direct access not permitted');
}
?>
