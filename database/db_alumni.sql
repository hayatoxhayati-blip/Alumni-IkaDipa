CREATE DATABASE IF NOT EXISTS db_alumni CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_alumni;

CREATE TABLE IF NOT EXISTS admin (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS jurusan (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama_jurusan VARCHAR(120) NOT NULL UNIQUE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS alumni (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nim VARCHAR(40) NOT NULL UNIQUE,
 nama VARCHAR(120) NOT NULL,
 jenis_kelamin ENUM('Laki-laki','Perempuan') DEFAULT NULL,
 email VARCHAR(120) DEFAULT NULL,
 telepon VARCHAR(30) DEFAULT NULL,
 alamat TEXT DEFAULT NULL,
 jurusan_id INT DEFAULT NULL,
 tahun_masuk YEAR DEFAULT NULL,
 tahun_lulus YEAR DEFAULT NULL,
 pekerjaan VARCHAR(120) DEFAULT NULL,
 perusahaan VARCHAR(120) DEFAULT NULL,
 foto VARCHAR(255) DEFAULT NULL,
 status_verifikasi ENUM('Menunggu','Terverifikasi') NOT NULL DEFAULT 'Terverifikasi',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_alumni_jurusan FOREIGN KEY (jurusan_id) REFERENCES jurusan(id) ON DELETE SET NULL
);

INSERT IGNORE INTO jurusan (nama_jurusan) VALUES
('Teknik Informatika'),('Sistem Informasi'),('Manajemen'),('Akuntansi'),('Ilmu Komunikasi');

-- Akun awal dibuat dengan menjalankan `php setup.php` (CLI) atau membuka
-- setup.php dengan ALLOW_SETUP=1. Password acak akan ditampilkan.
-- Hapus file setup.php setelah akun admin berhasil dibuat.
