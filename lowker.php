<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Info Lowker';$base='';$active='lowker';
require __DIR__.'/includes/header.php';
$id=(int)($_GET['id']??0);$q=trim($_GET['q']??'');
try {
    if ($id) { $st=$pdo->prepare("SELECT * FROM lowker WHERE id=?");$st->execute([$id]);$detail=$st->fetch(); }
    else { $detail=null; }
    $sql="SELECT * FROM lowker WHERE 1=1";$params=[];
    if ($q!=='') { $sql.=" AND (posisi LIKE ? OR perusahaan LIKE ? OR lokasi LIKE ?)";$params=["%$q%","%$q%","%$q%"]; }
    $sql.=" ORDER BY (deadline IS NULL), deadline ASC, created_at DESC";
    $st=$pdo->prepare($sql);$st->execute($params);$jobs=$st->fetchAll();
} catch (PDOException $e) { $detail=null;$jobs=[]; }
?>
<?php require __DIR__.'/includes/site_header.php'; ?>
<main class="container">
  <?php if($id && $detail): ?>
    <article class="article" style="padding:10px 0 60px">
      <a class="text-link balik" href="lowker.php">← Kembali ke daftar lowongan</a>
      <div class="eyebrow" style="margin-top:20px">INFO LOWONGAN KERJA</div>
      <h1><?=e($detail['posisi'])?></h1>
      <p class="muted"><?=e($detail['perusahaan']?:'Perusahaan belum diisi')?> · <?=e($detail['lokasi']?:'Lokasi belum diisi')?></p>
      <div class="card-meta" style="margin:16px 0 24px">
        <span class="badge"><?=e($detail['jenis'])?></span>
        <?php if($detail['gaji']): ?><span class="badge terra"><?=e($detail['gaji'])?></span><?php endif; ?>
        <?php if($detail['deadline']): ?><span class="badge">Batas lamaran: <?=e(tanggal_id($detail['deadline']))?></span><?php endif; ?>
      </div>
      <div class="panel"><h3 style="color:var(--navy)">Deskripsi pekerjaan</h3><div class="prose"><?=e($detail['deskripsi'])?></div></div>
      <?php if($detail['persyaratan']): ?><div class="panel"><h3 style="color:var(--navy)">Persyaratan</h3><div class="prose"><?=e($detail['persyaratan'])?></div></div><?php endif; ?>
      <?php if($detail['cara_lamar'] || $detail['kontak']): ?>
        <div class="panel"><h3 style="color:var(--navy)">Cara melamar</h3><div class="prose"><?=e($detail['cara_lamar'])?></div><?php if($detail['kontak']): ?><p style="margin-top:12px"><strong>Kontak:</strong> <?=e($detail['kontak'])?></p><?php endif; ?></div>
      <?php endif; ?>
    </article>
  <?php elseif($id): ?>
    <div class="page-title"><h1>Lowongan tidak ditemukan.</h1></div><div class="panel empty"><a class="text-link" href="lowker.php">Lihat lowongan lain →</a></div>
  <?php else: ?>
    <div class="page-title"><div class="eyebrow">PELUANG KARIER</div><h1>Info lowker.</h1><p class="muted">Lowongan kerja dan peluang karier untuk alumni IKADIPA.</p></div>
    <form class="searchbar" method="get"><input class="field" name="q" placeholder="Cari posisi, perusahaan, atau lokasi..." value="<?=e($q)?>"><button class="btn">Cari</button><?php if($q!==''): ?><a class="btn btn-light" href="lowker.php">Reset</a><?php endif; ?></form>
    <?php if(!$jobs): ?>
      <div class="panel empty">Belum ada lowongan yang ditampilkan.</div>
    <?php else: ?>
      <div class="content-grid">
        <?php foreach($jobs as $j): ?>
          <article class="content-card">
            <div class="card-body">
              <span class="badge"><?=e($j['jenis'])?></span>
              <?php if($j['gaji']): ?><span class="badge terra"><?=e($j['gaji'])?></span><?php endif; ?>
              <h3 style="margin-top:12px"><?=e($j['posisi'])?></h3>
              <p><?=e($j['perusahaan']?:'Perusahaan belum diisi')?></p>
              <div class="card-meta"><span>⌖ <?=e($j['lokasi']?:'-')?></span><span>· <?=e(tanggal_id($j['created_at']))?></span></div>
              <?php if($j['deadline']): ?><div class="card-meta"><span>Batas: <?=e(tanggal_id($j['deadline']))?></span></div><?php endif; ?>
              <p style="margin-top:12px"><a class="text-link" href="lowker.php?id=<?=$j['id']?>">Lihat detail →</a></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
