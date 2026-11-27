<?php
if (session_status() === PHP_SESSION_NONE) {
    $https = !empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off';
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => $https,
        ]);
    } else {
        session_set_cookie_params(0, '/', '', $https, true);
    }
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

/** Ambil nilai POST opsional: string kosong atau tidak ada menjadi null. */
function post_value($key) {
    $value = $_POST[$key] ?? null;
    if ($value === null || $value === '') return null;
    return is_string($value) ? trim($value) : $value;
}

/** URL absolut dari akar aplikasi (mendukung instalasi di subfolder). */
function app_url($path = '') {
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $dir = rtrim($dir, '/');
    if (substr($dir, -6) === '/admin') $dir = substr($dir, 0, -6);
    elseif (substr($dir, -7) === '/alumni') $dir = substr($dir, 0, -7);
    if ($dir === '.' || $dir === '/') $dir = '';
    return $dir . '/' . ltrim($path, '/');
}

function is_admin() { return !empty($_SESSION['admin_id']); }
function require_admin() {
    if (!is_admin()) { header('Location: ' . app_url('login.php')); exit; }
}

/* ---------- CSRF ---------- */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrf_field() {
    echo '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function csrf_valid() {
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
function require_csrf() {
    if (!csrf_valid()) {
        http_response_code(403);
        exit('Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.');
    }
}

/* ---------- Flash message ---------- */
function flash($message, $type = 'success') {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert ' . e($f['type']) . '">' . e($f['message']) . '</div>';
    }
}

/* ---------- Upload foto ---------- */
function handle_photo_upload($field, $current = null) {
    $current = $current ?: null;
    if (empty($_FILES[$field]['name'])) return [$current, null];

    $file = $_FILES[$field];
    if (!is_uploaded_file($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        return [$current, 'Foto tidak valid atau ukurannya melebihi 2 MB.'];
    }

    $mime = null;
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
    } elseif (function_exists('mime_content_type')) {
        $mime = mime_content_type($file['tmp_name']);
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) return [$current, 'Format foto harus JPG, PNG, atau WEBP.'];

    $size = @getimagesize($file['tmp_name']);
    if (!$size) return [$current, 'Isi file foto tidak valid.'];

    $name = 'alumni_' . bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    $dir = dirname(__DIR__) . '/assets/uploads/';
    if (!is_dir($dir) || !is_writable($dir)) return [$current, 'Folder assets/uploads belum dapat ditulis.'];
    if (!move_uploaded_file($file['tmp_name'], $dir . $name)) return [$current, 'Gagal menyimpan foto.'];

    return [$name, null];
}

function delete_photo($name) {
    if (!$name || preg_match('/[^A-Za-z0-9_.-]/', $name)) return;
    $path = dirname(__DIR__) . '/assets/uploads/' . $name;
    if (is_file($path)) @unlink($path);
}
