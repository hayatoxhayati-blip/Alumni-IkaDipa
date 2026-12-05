<?php
/**
 * Migrasi ringan: memastikan tabel-tabel konten website tersedia.
 * Dipanggil dari includes/functions.php sehingga cukup membuka website
 * sekali setelah update, tanpa perlu mengimpor ulang SQL secara manual.
 */
if (!function_exists('ikadipa_pastikan_tabel')) {
    function ikadipa_pastikan_tabel(PDO $pdo): void
    {
        static $done = false;
        if ($done) return;

        try {
            $ada = $pdo->query("SHOW TABLES LIKE 'kunjungan'")->fetchColumn();
            if ($ada) {
                // Tabel sudah ada: tetap pastikan kunci konten baru tersedia.
                ikadipa_contoh_konten($pdo);
                $done = true;
                return;
            }

            $sql = [
                "CREATE TABLE IF NOT EXISTS konten (
                    kunci VARCHAR(60) NOT NULL PRIMARY KEY,
                    judul VARCHAR(150) DEFAULT NULL,
                    isi TEXT,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                "CREATE TABLE IF NOT EXISTS struktur_organisasi (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    jabatan VARCHAR(100) NOT NULL,
                    nama VARCHAR(120) NOT NULL,
                    foto VARCHAR(255) DEFAULT NULL,
                    urutan INT NOT NULL DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                "CREATE TABLE IF NOT EXISTS blog (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    judul VARCHAR(200) NOT NULL,
                    ringkasan TEXT,
                    isi TEXT NOT NULL,
                    gambar VARCHAR(255) DEFAULT NULL,
                    penulis VARCHAR(100) DEFAULT 'IKADIPA',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                "CREATE TABLE IF NOT EXISTS agenda (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    judul VARCHAR(200) NOT NULL,
                    deskripsi TEXT,
                    tanggal_mulai DATETIME NOT NULL,
                    tanggal_selesai DATETIME DEFAULT NULL,
                    lokasi VARCHAR(150) DEFAULT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                "CREATE TABLE IF NOT EXISTS pengumuman (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    judul VARCHAR(200) NOT NULL,
                    isi TEXT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                "CREATE TABLE IF NOT EXISTS galeri (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    judul VARCHAR(150) NOT NULL,
                    tipe ENUM('Foto','Video') NOT NULL DEFAULT 'Foto',
                    file VARCHAR(255) DEFAULT NULL,
                    keterangan TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                "CREATE TABLE IF NOT EXISTS lowker (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    posisi VARCHAR(150) NOT NULL,
                    perusahaan VARCHAR(150) DEFAULT NULL,
                    lokasi VARCHAR(120) DEFAULT NULL,
                    jenis ENUM('Full-time','Part-time','Magang','Freelance','Lainnya') NOT NULL DEFAULT 'Full-time',
                    gaji VARCHAR(100) DEFAULT NULL,
                    deskripsi TEXT,
                    persyaratan TEXT,
                    cara_lamar TEXT,
                    kontak VARCHAR(150) DEFAULT NULL,
                    deadline DATE DEFAULT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                "CREATE TABLE IF NOT EXISTS pesan_kontak (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nama VARCHAR(120) NOT NULL,
                    email VARCHAR(120) NOT NULL,
                    subjek VARCHAR(150) DEFAULT NULL,
                    pesan TEXT NOT NULL,
                    dibaca TINYINT(1) NOT NULL DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                "CREATE TABLE IF NOT EXISTS kunjungan (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    ip VARCHAR(45) DEFAULT NULL,
                    halaman VARCHAR(200) DEFAULT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_kunjungan_waktu (created_at),
                    INDEX idx_kunjungan_ip (ip)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            ];
            foreach ($sql as $statement) {
                try { $pdo->exec($statement); } catch (PDOException $e) { /* tabel mungkin sudah ada */ }
            }
            ikadipa_contoh_konten($pdo);
            $done = true;
        } catch (PDOException $e) {
            // Jangan menghentikan halaman hanya karena migrasi gagal.
        }
    }
}

if (!function_exists('ikadipa_contoh_konten')) {
    function ikadipa_contoh_konten(PDO $pdo): void
    {
        try {
            $awal =<<<'SQL'
INSERT IGNORE INTO konten (kunci,judul,isi) VALUES
 ('sambutan_judul','Judul sambutan','Sambutan Ketua Umum IKADIPA'),
 ('sambutan_nama','Nama penandatangan','Ketua Umum IKADIPA'),
 ('sambutan_jabatan','Jabatan','Ketua Umum'),
 ('visi','Visi','Menjadi wadah yang menghubungkan alumni STMIK Dipanegara dalam jejaring yang saling mendukung dan menginspirasi.'),
 ('misi','Misi','Memfasilitasi komunikasi, kolaborasi, dan pengembangan karier serta membangun kontribusi alumni bagi institusi dan masyarakat.'),
 ('kontak_alamat','Alamat','Jl. Dipanegara No. 1, Makassar, Sulawesi Selatan'),
 ('kontak_email','Email','ikadipa@example.com'),
 ('kontak_telepon','Telepon / WhatsApp','0811-0000-0000'),
 ('kontak_jam','Jam operasional','Senin – Jumat, 08.00 – 16.00 WITA'),
 ('kontak_whatsapp','Nomor WhatsApp admin','0811-0000-0000'),
 ('kontak_wa_pesan','Pesan awal WhatsApp','Halo Admin IKADIPA, saya ingin bertanya...'),
 ('medsos_instagram','Link Instagram IKADIPA','https://instagram.com/ikadipa'),
 ('medsos_facebook','Link Facebook IKADIPA','https://facebook.com/ikadipa'),
 ('medsos_tiktok','Link TikTok IKADIPA','https://www.tiktok.com/@ikadipa');
SQL;
            $pdo->exec($awal);
            if (!(int)$pdo->query("SELECT COUNT(*) FROM struktur_organisasi")->fetchColumn()) {
                $pdo->exec("INSERT INTO struktur_organisasi (jabatan,nama,urutan) VALUES
                    ('Ketua Umum','Ketua Umum IKADIPA',1),('Wakil Ketua','Wakil Ketua IKADIPA',2),
                    ('Sekretaris','Sekretaris IKADIPA',3),('Bendahara','Bendahara IKADIPA',4)");
            }
            if (!(int)$pdo->query("SELECT COUNT(*) FROM blog")->fetchColumn()) {
                $pdo->exec("INSERT INTO blog (judul,ringkasan,isi,penulis) VALUES
                    ('Selamat datang di IKADIPA','Perkenalan ruang digital baru bagi keluarga alumni STMIK Dipanegara.','Selamat datang di website IKADIPA.\n\nMelalui ruang ini, kita dapat saling terhubung, berbagi cerita, dan membuka peluang kolaborasi. Silakan jelajahi menu-menu yang tersedia.','IKADIPA'),
                    ('Merawat jejaring alumni','Mengapa koneksi lama tetap relevan di dunia kerja.','Jejaring alumni sering kali menjadi pintu masuk bagi peluang baru. Jangan ragu untuk berkenalan kembali lewat direktori alumni.','Pengurus IKADIPA')");
            }
            if (!(int)$pdo->query("SELECT COUNT(*) FROM agenda")->fetchColumn()) {
                $pdo->exec("INSERT INTO agenda (judul,deskripsi,tanggal_mulai,lokasi) VALUES
                    ('Rapat koordinasi pengurus','Rapat rutin untuk menyusun program kerja komunitas.',DATE_ADD(CURDATE(), INTERVAL 7 DAY) + INTERVAL 10 HOUR,'Kantor IKADIPA'),
                    ('Halal bihalang alumni','Silaturahmi akbar keluarga besar alumni STMIK Dipanegara.',DATE_ADD(CURDATE(), INTERVAL 21 DAY) + INTERVAL 9 HOUR,'Aula Kampus')");
            }
            if (!(int)$pdo->query("SELECT COUNT(*) FROM pengumuman")->fetchColumn()) {
                $pdo->exec("INSERT INTO pengumuman (judul,isi) VALUES ('Pembukaan pendaftaran anggota','Pendaftaran anggota IKADIPA kini dibuka. Silakan daftar melalui menu Direktori Alumni dan lengkapi profil Anda.')");
            }
            if (!(int)$pdo->query("SELECT COUNT(*) FROM lowker")->fetchColumn()) {
                $pdo->exec("INSERT INTO lowker (posisi,perusahaan,lokasi,jenis,deskripsi,cara_lamar,deadline) VALUES
                    ('Frontend Developer','PT Example Digital','Makassar','Full-time','Bergabung dengan tim pengembangan produk web kami.','Kirim CV dan portofolio melalui email HRD.',DATE_ADD(CURDATE(), INTERVAL 30 DAY)),
                    ('Magang Administrasi','IKADIPA','Makassar','Magang','Mendukung kegiatan administrasi dan dokumentasi komunitas.','Kirim surat lamaran ke pengurus IKADIPA.',DATE_ADD(CURDATE(), INTERVAL 14 DAY))");
            }
        } catch (PDOException $e) { /* data contoh bersifat opsional */ }
    }
}

ikadipa_pastikan_tabel($pdo);
