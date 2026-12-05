<?php
header('Content-Type: application/xml; charset=utf-8');
$scheme = (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$base = $scheme . '://' . $host . $dir;

$halaman = [
    ['index.php', 'weekly', '1.0'],
    ['tentang.php', 'monthly', '0.7'],
    ['sambutan.php', 'monthly', '0.6'],
    ['struktur.php', 'monthly', '0.6'],
    ['blog.php', 'weekly', '0.8'],
    ['agenda.php', 'weekly', '0.8'],
    ['pengumuman.php', 'weekly', '0.8'],
    ['galeri.php', 'monthly', '0.6'],
    ['lowker.php', 'daily', '0.8'],
    ['kontak.php', 'monthly', '0.5'],
    ['statistik.php', 'weekly', '0.4'],
    ['alumni/index.php', 'weekly', '0.9'],
    ['update-alumni.php', 'monthly', '0.7'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($halaman as [$path, $freq, $priority]) {
    echo '  <url><loc>' . htmlspecialchars($base . '/' . $path, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>'
       . '<changefreq>' . $freq . '</changefreq><priority>' . $priority . '</priority></url>' . "\n";
}
echo '</urlset>' . "\n";
