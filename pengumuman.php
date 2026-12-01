<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Pengumuman';$base='';$active='pengumuman';
require __DIR__.'/includes/header.php';
$id=(int)($_GET['id']??0);
try {
    if ($id) { $st=$pdo->prepare("SELECT * FROM pengumuman WHERE id=?");$st->execute([$id]);$detail=$st->fetch(); }
    else { $detail=null; }
    $semua=$pdo->query("SELECT * FROM pengumuman ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) { $detail=null;$semua=[]; }
?>
<?php require __DIR__.'/includes/site_header.php'; ?>
<main class="container">
  <?php if($id && $detail): ?>
    <article class="article" style="padding:10px 0 60px">
      <a class="text-link balik" href="pengumuman.php">← Kembali ke pengumuman</a>
      <div class="eyebrow" style="margin-top:20px">PENGUMUMAN · <?=e(tanggal_id($detail['created_at']))?></div>
      <h1><?=e($detail['judul'])?></h1>
      <div class="isi prose" style="margin-top:18px"><?=e($detail['isi'])?></div>
    </article>
  <?php elseif($id): ?>
    <div class="page-title"><h1>Pengumuman tidak ditemukan.</h1></div><div class="panel empty"><a class="text-link" href="pengumuman.php">Lihat semua pengumuman →</a></div>
  <?php else: ?>
    <div class="page-title"><div class="eyebrow">INFORMASI PENTING</div><h1>Pengumuman.</h1><p class="muted">Kabar terbaru yang perlu diketahui seluruh alumni.</p></div>
    <?php if(!$semua): ?>
      <div class="panel empty">Belum ada pengumuman yang diterbitkan.</div>
    <?php else: ?>
      <?php $terbaru=array_shift($semua); ?>
      <div class="feature">
        <div><div class="eyebrow">PENGUMUMAN TERBARU</div><h2><?=e($terbaru['judul'])?></h2><p><?=e(ringkas($terbaru['isi'],230))?></p><p><a class="btn btn-light btn-small" href="pengumuman.php?id=<?=$terbaru['id']?>">Baca selengkapnya →</a></p></div>
        <div class="card-media">!</div>
      </div>
      <div class="content-grid">
        <?php foreach($semua as $p): ?>
          <article class="content-card">
            <div class="card-body">
              <span class="badge terra"><?=e(tanggal_id($p['created_at']))?></span>
              <h3 style="margin-top:12px"><?=e($p['judul'])?></h3>
              <p><?=e(ringkas($p['isi'],135))?></p>
              <p style="margin-top:12px"><a class="text-link" href="pengumuman.php?id=<?=$p['id']?>">Baca pengumuman →</a></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
