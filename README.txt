ALUMNI CONNECT - SISTEM INFORMASI DATABASE ALUMNI (IKADIPA)
============================================================

TEKNOLOGI
- PHP 8.x (PDO MySQL)
- MySQL / MariaDB
- HTML, CSS, JavaScript
- Laragon (lokal) / Apache atau Nginx (produksi)

============================================================
A. MENJALANKAN LOKAL (LARAGON)
============================================================
1. Letakkan folder project di C:\laragon\www\Alumni-IkaDipa
2. Nyalakan Laragon (Start All).
3. Buka http://localhost/phpmyadmin, import database/db_alumni.sql.
4. Format database.php sudah sesuai Laragon (127.0.0.1 / root / password kosong).
5. Buat akun admin lewat CLI:  php setup.php
   Password acak akan ditampilkan di terminal. Simpan baik-baik.
   (Alternatif: set ALLOW_SETUP=1 lalu buka http://localhost/Alumni-IkaDipa/setup.php)
6. HAPUS file setup.php setelah akun dibuat.
7. Buka http://localhost/Alumni-IkaDipa/
8. Login admin, lalu ubah password di menu Pengaturan.

============================================================
B. PASANG DI PRODUKSI (contoh: ikadipa.systemlji.com)
============================================================
1. Upload seluruh isi folder project ke document root domain
   (mis. /www/wwwroot/ikadipa.systemlji.com/).
2. Buat database di panel hosting (mis. nama db_alumni), lalu import
   database/db_alumni.sql melalui phpMyAdmin.
3. Set environment variable di panel hosting / .htaccess / php-fpm pool:
     DB_HOST = 127.0.0.1      (atau host DB dari hosting)
     DB_NAME = db_alumni
     DB_USER = <user database hosting>
     DB_PASS = <password database hosting>
   Jika hosting tidak mendukung env variable, edit langsung nilai default
   di config/database.php. Jangan biarkan user root + password kosong.
4. Akses https://domain/setup.php hanya dengan ALLOW_SETUP=1, atau lebih
   aman: jalankan `php setup.php` via terminal/aaPanel Terminal.
   Simpan password acak yang muncul, lalu HAPUS file setup.php.
5. Pastikan folder assets/uploads dapat ditulis PHP (chmod 755 atau 775,
   owner sesuai user PHP-FPM). File .htaccess di root, config/, includes/,
   dan database/ sudah melindungi file sensitif di Apache.
6. Untuk Nginx, tambahkan di server block (Apache .htaccess tidak dipakai Nginx):

     location ~ ^/(config|includes|database)/ { deny all; }
     location ~ \.(sql|txt|md|log)$ { deny all; }
     location = /setup.php { deny all; }
     location / { try_files $uri $uri/ /index.php?$query_string; }

7. Aktifkan SSL/HTTPS di panel hosting, lalu pastikan situs tidak dalam
   kondisi "stopped" (aaPanel: Website -> site -> Start).
8. di hosting, matikan display_errors (sudah diatur di .htaccess untuk Apache;
   untuk Nginx set di php.ini / php-fpm: display_errors = Off).

============================================================
C. FITUR
============================================================
- Beranda & direktori alumni publik (pencarian + filter jurusan)
- Registrasi alumni publik (status Menunggu, diverifikasi admin)
- Detail profil alumni
- Login/logout admin (password_hash + session regenerasi)
- Dashboard statistik
- CRUD data alumni + upload foto (JPG/PNG/WEBP, maks 2 MB)
- Verifikasi pendaftaran, CRUD jurusan
- Laporan & cetak lewat browser

============================================================
D. KEAMANAN YANG SUDAH DITERAPKAN
============================================================
- CSRF token di semua form & aksi ubah data (verify/delete/logout)
- Upload foto: cek MIME + getimagesize + batas ukuran + nama acak
- Session cookie: httponly, samesite=Lax, secure saat HTTPS
- Detail error database tidak ditampilkan ke pengunjung (ditulis ke log)
- setup.php hanya bisa diakses via CLI atau dengan ALLOW_SETUP=1
- .htaccess/aturan Nginx memblokir akses langsung ke file sensitif

CATATAN: ubah password admin bawaan segera setelah install. Folder
assets/uploads harus dapat ditulisi oleh PHP. Ekspor Excel/PDF belum
tersedia; laporan mendukung cetak dari browser.

============================================================
E. MENU WEBSITE TAMBAHAN (DI BERANDA)
============================================================
Menu publik: Tentang Kami (Sambutan, Struktur Kepengurusan), Blog,
Agenda, Pengumuman, Galeri (Foto & Video), Info Lowker, Kontak,
Update Data Alumni, dan Statistik kunjungan web.

"Update Data Alumni" (update-alumni.php) memungkinkan alumni mengubah
data sendiri setelah verifikasi NIM + email yang terdaftar. NIM tidak
bisa diubah, status verifikasi tidak berubah, dan semua input memakai
CSRF. Foto profil bisa diganti (JPG/PNG/WEBP, maks 2 MB).

- Tabel-tabel pendukung (konten, struktur_organisasi, blog, agenda,
  pengumuman, galeri, lowker, pesan_kontak, kunjungan) dibuat otomatis
  oleh includes/schema.php saat website pertama kali dibuka setelah
  update, berikut data contohnya. Tidak perlu import SQL manual.
- Semua form publik dan admin memakai token CSRF.
- Konten dikelola lewat dashboard admin: menu "KONTEN WEBSITE" ->
  Konten website (tab Sambutan, Visi & Misi, Struktur, Blog, Agenda,
  Pengumuman, Galeri, Info Lowker, Info Kontak), serta "Pesan Masuk"
  untuk pesan dari formulir Kontak.
- Statistik kunjungan dihitung satu kali per sesi setiap 2 menit
  (lihat halaman Statistik).
- Galeri: file diunggah ke assets/uploads/. Untuk video, kolom file
  juga bisa diisi URL YouTube (embed otomatis).

Catatan instalasi di mesin ini: MySQL Laragon berjalan di port 4400,
maka config/database.php memakai DB_HOST = 127.0.0.1:4400. Sesuaikan
kembali jika port database berbeda.

============================================================
F. OPTIMASI (KECEPATAN, SEO, DATABASE, KEAMANAN)
============================================================
- .htaccess: gzip/deflate, cache statis 1 bulan untuk CSS/JS/gambar,
  header keamanan (nosniff, X-Frame-Options, Referrer-Policy,
  Permissions-Policy), blokir folder .git dan file sensitif.
- assets/uploads/.htaccess: matikan engine PHP dan blokir file .php
  di folder upload.
- Font Google dimuat non-blocking (preload + media=print/onload),
  JS dimuat dengan defer, gambar konten memakai loading="lazy".
- SEO: meta description, canonical, Open Graph, JSON-LD Organization,
  favicon, robots.txt, dan sitemap.php (URL mengikuti host yang
  diakses). Ganti tautan Sitemap di robots.txt dengan domain produksi
  saat dipasang online.
- Query statistik memakai rentang tanggal agar indeks terpakai.
- Indeks database ditambahkan pada kolom yang sering dipakai:
  alumni(status_verifikasi, created_at, jurusan_id), blog(created_at),
  agenda(tanggal_mulai), pengumuman(created_at), galeri(tipe),
  lowker(deadline), pesan_kontak(created_at, dibaca),
  kunjungan(halaman), struktur_organisasi(urutan).
- Form kontak dibatasi satu pesan per 30 detik per sesi.

============================================================
G. HUBUNGI ADMIN LEWAT WHATSAPP
============================================================
- Tombol mengambang "Chat Admin" muncul di semua halaman publik.
- Halaman Kontak juga memuat tautan WhatsApp di daftar kontak dan
  tombol "Chat via WhatsApp".
- Nomor dan pesan awal diatur di dashboard admin:
  KONTEN WEBSITE -> Konten website -> tab Info Kontak
  (kolom "Nomor WhatsApp admin" dan "Pesan awal saat klik tombol
  WhatsApp").
- Nomor bisa ditulis bebas (contoh 0812-3456-7890, +62..., atau
  62812...); sistem otomatis mengubahnya ke format wa.me/62...
- Sebelum dipakai, ganti nomor contoh 0811-0000-0000 dengan nomor
  admin yang sebenarnya.

Media sosial:
- Ikon Instagram, Facebook, dan TikTok tampil di footer semua halaman
  publik dan bisa diklik (target="_blank").
- Tautan juga tampil di halaman Kontak.
- Atur alamatnya di dashboard admin: KONTEN WEBSITE -> Info Kontak
  (kolom "Link Instagram IKADIPA", "Link Facebook IKADIPA", dan
  "Link TikTok IKADIPA").
- Nilai awal masih alamat contoh (@ikadipa); ganti dengan akun resmi
  IKADIPA. Ikon otomatis tersembunyi jika kolom dikosongkan.
