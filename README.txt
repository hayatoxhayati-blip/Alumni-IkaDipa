ALUMNI CONNECT - SISTEM INFORMASI DATABASE ALUMNI
=================================================

TEKNOLOGI
- PHP 8.x (PDO)
- MySQL / MariaDB
- HTML, CSS, JavaScript
- Laragon

CARA MENJALANKAN
1. Ekstrak folder alumni-system ke C:\laragon\www\
2. Buka Laragon, klik Start All.
3. Buka http://localhost/phpmyadmin
4. Import file database/db_alumni.sql. File ini membuat database db_alumni beserta tabel-tabelnya.
5. Pastikan pengaturan database di config/database.php sesuai Laragon (default: host 127.0.0.1, user root, password kosong).
6. Buka http://localhost/alumni-system/setup.php untuk membuat akun admin awal.
7. Setelah akun dibuat, HAPUS file setup.php demi keamanan.
8. Buka http://localhost/alumni-system/

LOGIN ADMIN AWAL
Username: admin
Password: admin123

Segera ubah password melalui menu Pengaturan setelah login.

FITUR
- Beranda dan direktori alumni publik
- Pencarian alumni dan filter jurusan
- Registrasi alumni publik dengan status Menunggu
- Detail profil alumni
- Login/logout admin dengan password_hash dan session
- Dashboard statistik
- CRUD data alumni dan upload foto
- Verifikasi pendaftaran alumni
- CRUD jurusan (tambah/hapus)
- Laporan dan cetak melalui browser

CATATAN
- Ini merupakan starter project untuk pengembangan dan demonstrasi lokal.
- Sebelum dipakai secara online/produksi, tambahkan CSRF protection, pembatasan percobaan login, validasi upload lebih ketat, audit log, backup database, dan HTTPS.
- Fitur ekspor Excel/PDF belum ditambahkan; halaman laporan mendukung cetak browser.
- Folder assets/uploads harus dapat ditulisi oleh PHP.
