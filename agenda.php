<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Agenda';$base='';$active='agenda';
require __DIR__.'/includes/header.php';
$tab=($_GET['t']??'depan')==='lalu'?'lalu':'depan';
try {
    $where=$tab==='depan'?"WHERE tanggal_mulai >= CURDATE()":"WHERE tanggal_mulai < CURDATE()";
    $order=$tab==='depan'?'ASC':'DESC';
    $agenda=$pdo->query("SELECT * FROM agenda $where ORDER BY tanggal_mulai $order LIMIT 30")->fetchAll();
    $n_depan=(int)$pdo->query("SELECT COUNT(*) FROM agenda WHERE tanggal_mulai >= CURDATE()")->fetchColumn();
    $n_lalu=(int)$pdo->query("SELECT COUNT(*) FROM agenda WHERE tanggal_mulai < CURDATE()")->fetchColumn();
} catch (PDOException $e) { $agenda=[];$n_depan=0;$n_lalu=0; }
?>
<?php require __DIR__.'/includes/site_header.php'; ?>
<main class="container">
  <div class="page-title"><div class="eyebrow">KALENDER KOMUNITAS</div><h1>Agenda kegiatan.</h1><p class="muted">Jadwal acara dan kegiatan komunitas alumni.</p></div>
  <div class="tabs">
    <a class="tab <?=$tab==='depan'?'aktif':''?>" href="agenda.php?t=depan">Akan datang (<?=$n_depan?>)</a>
    <a class="tab <?=$tab==='lalu'?'aktif':''?>" href="agenda.php?t=lalu">Sudah berlalu (<?=$n_lalu?>)</a>
  </div>
  <?php if(!$agenda): ?>
    <div class="panel empty">Belum ada agenda pada kategori ini.</div>
  <?php else: ?>
    <div class="timeline">
      <?php foreach($agenda as $g):
        $waktu=strtotime($g['tanggal_mulai']);
        $bulan=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
      ?>
        <article class="agenda-card">
          <div class="agenda-tanggal"><strong><?=date('j',$waktu)?></strong><small><?=$bulan[(int)date('n',$waktu)-1]?> <?=date('Y',$waktu)?></small></div>
          <div>
            <h3><?=e($g['judul'])?></h3>
            <p><?=e(ringkas($g['deskripsi'],190))?></p>
            <?php if($g['lokasi']): ?><div class="lokasi">⌖ <?=e($g['lokasi'])?></div><?php endif; ?>
          </div>
          <span class="badge"><?=e(tanggal_id($g['tanggal_mulai'],true))?></span>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
