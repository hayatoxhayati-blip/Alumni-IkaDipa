<?php
// Kompresi respons HTML/CSS/JSON bila browser mendukungnya.
if (PHP_SAPI !== 'cli' && !headers_sent() && function_exists('ob_gzhandler')) {
    ob_start('ob_gzhandler');
}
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

/* ---------- Upload foto alumni ---------- */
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

/* ---------- Migrasi ringan tabel konten website ---------- */
require_once __DIR__ . '/schema.php';

/* ---------- Helper konten & tampilan ---------- */
function konten($kunci, $default = '') {
    static $cache = [];
    global $pdo;
    if (!array_key_exists($kunci, $cache)) {
        try {
            $st = $pdo->prepare("SELECT isi FROM konten WHERE kunci=?");
            $st->execute([$kunci]);
            $nilai = $st->fetchColumn();
            $cache[$kunci] = ($nilai !== false && $nilai !== null && $nilai !== '') ? $nilai : $default;
        } catch (PDOException $e) {
            $cache[$kunci] = $default;
        }
    }
    return $cache[$kunci];
}

function tanggal_id($value, $dengan_waktu = false) {
    if (!$value) return '-';
    $bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $waktu = strtotime($value);
    if (!$waktu) return e($value);
    $teks = date('j', $waktu) . ' ' . $bulan[(int)date('n', $waktu) - 1] . ' ' . date('Y', $waktu);
    if ($dengan_waktu) $teks .= ' · ' . date('H:i', $waktu) . ' WITA';
    return $teks;
}

function ringkas($teks, $panjang = 150) {
    $teks = trim(strip_tags((string)$teks));
    if (mb_strlen($teks) <= $panjang) return $teks;
    return mb_substr($teks, 0, $panjang) . '…';
}

function upload_gambar($field, $prefix = 'gambar') {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
    $file = $_FILES[$field];
    if ($file['size'] > 3 * 1024 * 1024) return null;
    $izin = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp', 'image/gif'=>'gif'];
    $info = @getimagesize($file['tmp_name']);
    $tipe = $info['mime'] ?? null;
    if (!$tipe || !isset($izin[$tipe])) return null;
    $folder = __DIR__ . '/../assets/uploads/';
    if (!is_dir($folder)) @mkdir($folder, 0755, true);
    $nama = $prefix . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $izin[$tipe];
    return move_uploaded_file($file['tmp_name'], $folder . $nama) ? $nama : null;
}

function upload_media($field, $prefix = 'media') {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
    $file = $_FILES[$field];
    if ($file['size'] > 25 * 1024 * 1024) return null;
    $izin = [
        'image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif',
        'video/mp4'=>'mp4','video/webm'=>'webm','video/quicktime'=>'mov','video/x-m4v'=>'m4v'
    ];
    $mime = function_exists('mime_content_type') ? mime_content_type($file['tmp_name']) : ($file['type'] ?? '');
    if (!$mime || !isset($izin[$mime])) return null;
    $folder = __DIR__ . '/../assets/uploads/';
    if (!is_dir($folder)) @mkdir($folder, 0755, true);
    $nama = $prefix . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $izin[$mime];
    return move_uploaded_file($file['tmp_name'], $folder . $nama) ? $nama : null;
}

function hapus_gambar($nama) {
    if (!$nama || str_contains($nama, '://')) return;
    $path = __DIR__ . '/../assets/uploads/' . basename($nama);
    if (is_file($path)) @unlink($path);
}

function catat_kunjungan() {
    global $pdo;
    // Satu kali per sesi setiap 2 menit agar refresh tidak menggandakan angka.
    $sekarang = time();
    if (!empty($_SESSION['kunjungan_terakhir']) && $sekarang - (int)$_SESSION['kunjungan_terakhir'] < 120) return;
    $_SESSION['kunjungan_terakhir'] = $sekarang;
    try {
        $st = $pdo->prepare("INSERT INTO kunjungan (ip, halaman, created_at) VALUES (?,?,NOW())");
        $st->execute([
            $_SERVER['REMOTE_ADDR'] ?? '',
            basename($_SERVER['SCRIPT_NAME'] ?? 'index.php')
        ]);
    } catch (PDOException $e) {
        // Statistik tidak boleh mengganggu halaman utama.
    }
}

/* ---------- WhatsApp ---------- */
/** Ubah nomor lokal/format apa pun menjadi tautan wa.me yang valid. */
function wa_link($nomor, $pesan = '') {
    $nomor = preg_replace('/\D+/', '', (string)$nomor);
    if ($nomor === '') return '';
    if (strpos($nomor, '62') === 0) {
        // sudah format internasional
    } elseif (strpos($nomor, '0') === 0) {
        $nomor = '62' . substr($nomor, 1);
    } elseif (strlen($nomor) <= 9) {
        $nomor = '62' . $nomor;
    }
    if (strlen($nomor) < 9 || strlen($nomor) > 15) return '';
    $tautan = 'https://wa.me/' . $nomor;
    $pesan = trim((string)$pesan);
    if ($pesan !== '') $tautan .= '?text=' . rawurlencode($pesan);
    return $tautan;
}

/** Tautan chat ke nomor WhatsApp admin yang diatur di menu Info Kontak. */
function wa_admin_link($pesan = null) {
    $nomor = konten('kontak_whatsapp', '');
    if ($pesan === null) {
        $pesan = konten('kontak_wa_pesan', 'Halo Admin IKADIPA, saya ingin bertanya...');
    }
    return wa_link($nomor, $pesan);
}
