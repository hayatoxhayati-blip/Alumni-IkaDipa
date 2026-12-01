<?php
// Konfigurasi database.
// Untuk produksi, set environment variable DB_HOST, DB_NAME, DB_USER, DB_PASS
// di panel hosting (atau edit nilai default di bawah).
$host = getenv('DB_HOST') ?: '127.0.0.1:4400'; // port MySQL Laragon di mesin ini
$db   = getenv('DB_NAME') ?: 'db_alumni';
$user = getenv('DB_USER') ?: 'root';
$passEnv = getenv('DB_PASS');
$pass = $passEnv === false ? '' : $passEnv;
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Jangan tampilkan detail koneksi ke pengunjung; simpan di log server.
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Hubungi administrator sistem.');
}
