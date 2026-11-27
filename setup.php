<?php
/*
 * Pembuatan akun admin awal.
 * Akses hanya lewat CLI:  php setup.php
 * Atau, jika hosting tidak menyediakan CLI, set environment variable
 * ALLOW_SETUP=1 lalu buka /setup.php di browser.
 * Hapus file ini setelah akun admin dibuat.
 */
require_once __DIR__ . '/config/database.php';

$allowed = PHP_SAPI === 'cli' || getenv('ALLOW_SETUP') === '1';
if (!$allowed) {
    http_response_code(404);
    exit;
}

$check = $pdo->query("SELECT COUNT(*) FROM admin")->fetchColumn();
if ($check) {
    exit("Akun admin sudah tersedia. Hapus file setup.php dan ubah password melalui menu Pengaturan.\n");
}

$password = getenv('ADMIN_PASSWORD') ?: bin2hex(random_bytes(6)); // 12 karakter acak
$stmt = $pdo->prepare("INSERT INTO admin(nama, username, password) VALUES(?,?,?)");
$stmt->execute(['Administrator', 'admin', password_hash($password, PASSWORD_DEFAULT)]);

$cli = PHP_SAPI === 'cli';
$nl = $cli ? "\n" : '<br>';
echo 'Akun admin berhasil dibuat.' . $nl
    . 'Username: admin' . $nl
    . 'Password: ' . $password . $nl
    . '<strong>Segera simpan password ini, ubah melalui menu Pengaturan, lalu HAPUS file setup.php.</strong>' . $nl;
