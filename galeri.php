<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Galeri';$base='';$active='galeri';
require __DIR__.'/includes/header.php';
$t=($_GET['t']??'foto')==='video'?'video':'foto';
try {
    $st=$pdo->prepare("SELECT * FROM galeri WHERE tipe=? ORDER BY created_at DESC");$st->execute([$t==='foto'?'Foto':'Video']);$items=$st->fetchAll();
    $n_foto=(int)$pdo->query("SELECT COUNT(*) FROM galeri WHERE tipe='Foto'")->fetchColumn();
    $n_video=(int)$pdo->query("SELECT COUNT(*) FROM galeri WHERE tipe='Video'")->fetchColumn();
} catch (PDOException $e) { $items=[];$n_foto=0;$n_video=0; }
function embed_video($url) {
    if (!$url) return '';
    if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/)|youtu\.be/)([\w-]+)~i', $url, $m)) {
        return 'https://www.youtube.com/embed/' . $m[1];
    }
    return $url;
}
?>
<?php require __DIR__.'/includes/site_header.php'; ?>
<main class="container">
  <div class="page-title"><div class="eyebrow">DOKUMENTASI KOMUNITAS</div><h1>Galeri kegiatan.</h1><p class="muted">Momen-momen bersama keluarga besar alumni dalam foto dan video.</p></div>
  <div class="tabs">
    <a class="tab <?=$t==='foto'?'aktif':''?>" href="galeri.php?t=foto">Foto (<?=$n_foto?>)</a>
    <a class="tab <?=$t==='video'?'aktif':''?>" href="galeri.php?t=video">Video (<?=$n_video?>)</a>
  </div>
  <?php if(!$items): ?>
    <div class="panel empty">Belum ada <?= $t==='foto'?'foto':'video' ?> yang diunggah.</div>
  <?php else: ?>
    <div class="gallery-grid">
      <?php foreach($items as $g): ?>
        <article class="gallery-item">
          <div class="frame">
            <?php if($t==='foto'): ?>
              <?php if($g['file']): ?><a href="assets/uploads/<?=e($g['file'])?>" target="_blank" rel="noopener"><img loading="lazy" decoding="async" src="assets/uploads/<?=e($g['file'])?>" alt="<?=e($g['judul'])?>"></a><?php else: ?><span>▣</span><?php endif; ?>
            <?php else: ?>
              <?php if($g['file']): ?>
                <?php if(str_contains($g['file'],'://')): ?><iframe src="<?=e(embed_video($g['file']))?>" title="<?=e($g['judul'])?>" allowfullscreen loading="lazy"></iframe><?php else: ?><video src="assets/uploads/<?=e($g['file'])?>" controls></video><?php endif; ?>
              <?php else: ?><span>▶</span><?php endif; ?>
            <?php endif; ?>
          </div>
          <div class="caption"><strong><?=e($g['judul'])?></strong><small><?=e($g['keterangan'] ?: tanggal_id($g['created_at']))?></small></div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
