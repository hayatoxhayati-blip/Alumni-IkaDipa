<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Struktur Kepengurusan';$base='';$active='struktur';
require __DIR__.'/includes/header.php';
try {
    $pengurus=$pdo->query("SELECT * FROM struktur_organisasi ORDER BY urutan ASC, id ASC")->fetchAll();
} catch (PDOException $e) { $pengurus=[]; }
?>
<?php require __DIR__.'/includes/site_header.php'; ?>
<main class="container">
  <div class="page-title"><div class="eyebrow">TENTANG KAMI</div><h1>Struktur Kepengurusan</h1><p class="muted">Susunan pengurus IKADIPA dan bidang yang mereka amanahi.</p></div>
  <?php if(!$pengurus): ?>
    <div class="panel empty">Struktur kepengurusan belum ditambahkan. Silakan hubungi admin website untuk mengisi data ini.</div>
  <?php else: ?>
    <div class="struktur-grid">
      <?php foreach($pengurus as $p): ?>
        <article class="struktur-card">
          <?php if($p['foto']): ?><img loading="lazy" decoding="async" src="assets/uploads/<?=e($p['foto'])?>" alt="Foto <?=e($p['nama'])?>"><?php else: ?><div class="avatar"><span><?=e(strtoupper(substr($p['nama'],0,1)))?></span></div><?php endif; ?>
          <div class="info"><strong><?=e($p['nama'])?></strong><small><?=e($p['jabatan'])?></small></div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <div style="margin-top:26px"><a class="btn btn-light btn-small" href="sambutan.php">← Lihat sambutan ketua</a></div>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
