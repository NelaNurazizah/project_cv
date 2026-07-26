<?php
// config/helpers.php
// Fungsi utilitas: sanitasi, auth, middleware

// Session configuration: secure defaults for development on localhost
if (session_status() === PHP_SESSION_NONE) {
    // Use cookie params - adjust secure flag if using HTTPS
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

require_once __DIR__ . '/database.php';

// sanitize output for HTML
function e($v) {
    return htmlspecialchars(trim((string)$v), ENT_QUOTES, 'UTF-8');
}

// upload helpers
function resolve_uploads_path() {
    $uploadDir = realpath(__DIR__ . '/../uploads');
    if (!$uploadDir) {
        $uploadDir = __DIR__ . '/../uploads';
    }
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    return $uploadDir;
}

function safe_upload_name($prefix, $userId, $extension) {
    $cleanExt = preg_replace('/[^a-z0-9]/i', '', strtolower($extension));
    return sprintf('%s_%d_%d.%s', $prefix, $userId, time(), $cleanExt);
}

function validate_image_upload(array $file, &$error, $maxSize = 2097152) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Image upload error.';
        return false;
    }
    if ($file['size'] > $maxSize) {
        $error = 'Image must be smaller than ' . ($maxSize / 1024 / 1024) . 'MB.';
        return false;
    }
    $allowedMime = ['image/jpeg', 'image/png', 'image/jpg'];
    $allowedExt = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowedMime, true) || !in_array($ext, $allowedExt, true)) {
        $error = 'Photo must be JPG or PNG.';
        return false;
    }
    if (!getimagesize($file['tmp_name'])) {
        $error = 'Uploaded file is not a valid image.';
        return false;
    }
    return true;
}

function validate_pdf_upload(array $file, &$error, $maxSize = 5242880) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'File upload error.';
        return false;
    }
    if ($file['size'] > $maxSize) {
        $error = 'File must be smaller than ' . ($maxSize / 1024 / 1024) . 'MB.';
        return false;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mime = mime_content_type($file['tmp_name']);
    if ($ext !== 'pdf' || $mime !== 'application/pdf') {
        $error = 'File must be a valid PDF.';
        return false;
    }
    return true;
}

// AUTH helpers
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

// Redirect helper
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Middleware helpers
function require_login() {
    if (!is_logged_in()) {
        redirect('/project_cv/login.php');
    }
}

function require_admin() {
    if (!is_logged_in() || !is_admin()) {
        redirect('/project_cv/login.php');
    }
}

function require_user() {
    if (!is_logged_in()) {
        redirect('/project_cv/login.php');
    }
    if (is_admin()) {
        // admin can also view user pages, but you may restrict if desired
        return;
    }
}

// Flash message helper (simple)
function flash_set($key, $msg) {
    $_SESSION['flash'][$key] = $msg;
}

function flash_get($key) {
    $v = $_SESSION['flash'][$key] ?? null;
    if (isset($_SESSION['flash'][$key])) unset($_SESSION['flash'][$key]);
    return $v;
}

?>
