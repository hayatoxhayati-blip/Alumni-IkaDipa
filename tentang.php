<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Tentang Kami';$base='';$active='tentang';
require __DIR__.'/includes/header.php';
$visi=konten('visi','Menjadi wadah yang menghubungkan alumni STMIK Dipanegara dalam jejaring yang saling mendukung dan menginspirasi.');
$misi=konten('misi','Memfasilitasi komunikasi, kolaborasi, dan pengembangan karier serta membangun kontribusi alumni bagi institusi dan masyarakat.');
?>
<?php require __DIR__.'/includes/site_header.php'; ?>
<main class="container">
  <div class="page-title"><div class="eyebrow">OUR PURPOSE</div><h1>Tentang IKADIPA</h1><p class="muted">Ikatan Alumni STMIK Dipanegara — satu ruang untuk menjaga hubungan yang pernah dimulai di ruang belajar.</p></div>
  <div class="panel" style="line-height:1.9;max-width:840px">
    <h2 style="color:var(--navy)">Lebih dari sekadar direktori.</h2>
    <p>IKADIPA adalah komunitas alumni yang berdiri untuk merawat jejaring, berbagi perjalanan, dan membuka peluang baru bagi keluarga besar alumni STMIK Dipanegara. Melalui website ini, alumni dapat menemukan teman seperjalanan, mengikuti kegiatan, serta mengakses informasi dan peluang karier.</p>
    <p>Sistem ini juga membantu pengurus mengelola data alumni dan konten komunitas secara terpusat agar informasi tetap mudah diakses dan mutakhir.</p>
  </div>
  <div class="section" style="padding-left:0;padding-right:0">
    <div class="quick-grid">
      <a class="quick-card" href="sambutan.php"><span class="ico">✉</span><strong>Sambutan</strong><small>Sepatah kata dari pimpinan IKADIPA untuk seluruh alumni.</small></a>
      <a class="quick-card" href="struktur.php"><span class="ico">♙</span><strong>Struktur Kepengurusan</strong><small>Kenali susunan pengurus dan bidang tugasnya.</small></a>
    </div>
  </div>
  <div class="content-grid" style="grid-template-columns:1fr 1fr;margin-bottom:40px">
    <div class="panel"><span class="badge">Visi</span><p class="prose" style="margin-bottom:0"><?=e($visi)?></p></div>
    <div class="panel"><span class="badge terra">Misi</span><p class="prose" style="margin-bottom:0"><?=e($misi)?></p></div>
  </div>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
