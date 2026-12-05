<?php
/**
 * Ikon media sosial IKADIPA. Link diatur di admin: Info Kontak.
 */
$medsos = [
    [
        'nama' => 'Instagram',
        'url'  => konten('medsos_instagram', ''),
        'warna' => 'ig',
        'svg' => '<path d="M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.43.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.43.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41-.56-.22-.96-.48-1.38-.9-.42-.42-.68-.82-.9-1.38-.16-.43-.36-1.06-.41-2.23-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.43-.16 1.06-.36 2.23-.41 1.27-.06 1.65-.07 4.85-.07M12 7.43a4.57 4.57 0 1 0 0 9.14 4.57 4.57 0 0 0 0-9.14zm0 7.54a2.97 2.97 0 1 1 0-5.94 2.97 2.97 0 0 1 0 5.94zm5.84-7.7a1.07 1.07 0 1 0 0 2.14 1.07 1.07 0 0 0 0-2.14z"/>',
    ],
    [
        'nama' => 'Facebook',
        'url'  => konten('medsos_facebook', ''),
        'warna' => 'fb',
        'svg' => '<path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.52 1.49-3.91 3.77-3.91 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.78-1.63 1.57v1.89h2.78l-.45 2.91h-2.33V22c4.78-.76 8.44-4.92 8.44-9.94z"/>',
    ],
    [
        'nama' => 'TikTok',
        'url'  => konten('medsos_tiktok', ''),
        'warna' => 'tt',
        'svg' => '<path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.2v12.9a2.5 2.5 0 1 1-2.2-2.48V10.2a5.7 5.7 0 1 0 5.4 5.7V8.2a7.5 7.5 0 0 0 4.3 1.38V6.4a4.4 4.4 0 0 1-1.24-.58z"/>',
    ],
];

$tersedia = [];
foreach ($medsos as $item) {
    $url = trim((string)$item['url']);
    if ($url !== '' && filter_var($url, FILTER_VALIDATE_URL)
        && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true)) {
        $tersedia[] = $item;
    }
}
if ($tersedia): ?>
<div class="social-links">
  <span class="social-label">Ikuti kami</span>
  <?php foreach ($tersedia as $item): ?>
    <a class="social-link social-<?= e($item['warna']) ?>" href="<?= e($item['url']) ?>" target="_blank" rel="noopener" aria-label="IKADIPA di <?= e($item['nama']) ?>" title="<?= e($item['nama']) ?> IKADIPA">
      <svg viewBox="0 0 24 24" aria-hidden="true"><?= $item['svg'] ?></svg>
    </a>
  <?php endforeach; ?>
</div>
<?php endif; ?>
