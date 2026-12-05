<?php
/**
 * Header publik bersama untuk seluruh halaman website.
 * Variabel: $base (prefix path), $active (kunci menu aktif).
 */
$base   = $base ?? '';
$active = $active ?? '';
catat_kunjungan();

$nav_links = [
    'beranda'    => ['Beranda',          'index.php'],
    'alumni'     => ['Direktori Alumni', 'alumni/index.php'],
    'update'     => ['Update Data Alumni', 'update-alumni.php'],
    'blog'       => ['Blog',             'blog.php'],
    'agenda'     => ['Agenda',           'agenda.php'],
    'pengumuman' => ['Pengumuman',       'pengumuman.php'],
    'galeri'     => ['Galeri',           'galeri.php'],
    'lowker'     => ['Info Lowker',      'lowker.php'],
    'kontak'     => ['Kontak',           'kontak.php'],
    'statistik'  => ['Statistik',        'statistik.php'],
];
$tentang_aktif = in_array($active, ['tentang', 'sambutan', 'struktur'], true);
?>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e($base) ?>index.php">
      <img class="brand-logo" src="<?= e($base) ?>assets/images/logo-ikadipa.png" alt="IKADIPA - Ikatan Alumni STMIK Dipanegara">
      <span class="brand-caption">
        <strong class="ikadipa-title"><span>IKA</span><span>DIPA</span></strong>
        <small>IKATAN ALUMNI STMIK DIPANEGARA</small>
      </span>
    </a>

    <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mainNav">
      <span></span><span></span><span></span>
    </button>

    <nav class="main-nav" id="mainNav" aria-label="Navigasi utama">
      <a class="nav-link <?= $active === 'beranda' ? 'aktif' : '' ?>" href="<?= e($base . $nav_links['beranda'][1]) ?>">Beranda</a>
      <a class="nav-link <?= $active === 'alumni' ? 'aktif' : '' ?>" href="<?= e($base . $nav_links['alumni'][1]) ?>">Direktori Alumni</a>
      <a class="nav-link <?= $active === 'update' ? 'aktif' : '' ?>" href="<?= e($base . $nav_links['update'][1]) ?>">Update Data Alumni</a>

      <div class="nav-item <?= $tentang_aktif ? 'aktif' : '' ?>">
        <button class="sub-toggle" type="button" aria-expanded="false" aria-controls="submenuTentang">
          Tentang Kami <span class="caret" aria-hidden="true"></span>
        </button>
        <div class="submenu" id="submenuTentang">
          <a class="<?= $active === 'tentang' ? 'aktif' : '' ?>" href="<?= e($base) ?>tentang.php">Profil IKADIPA</a>
          <a class="<?= $active === 'sambutan' ? 'aktif' : '' ?>" href="<?= e($base) ?>sambutan.php">Sambutan</a>
          <a class="<?= $active === 'struktur' ? 'aktif' : '' ?>" href="<?= e($base) ?>struktur.php">Struktur Kepengurusan</a>
        </div>
      </div>

      <?php foreach (['blog','agenda','pengumuman','galeri','lowker','kontak','statistik'] as $kunci): ?>
        <a class="nav-link <?= $active === $kunci ? 'aktif' : '' ?>" href="<?= e($base . $nav_links[$kunci][1]) ?>"><?= e($nav_links[$kunci][0]) ?></a>
      <?php endforeach; ?>

      <a class="nav-login" href="<?= e($base) ?>login.php">Login Admin <span aria-hidden="true">↗</span></a>
    </nav>
  </div>
</header>
<?php require __DIR__ . '/wa_float.php'; ?>
