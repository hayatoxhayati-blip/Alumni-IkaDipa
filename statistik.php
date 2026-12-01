<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Statistik Kunjungan';$base='';$active='statistik';
require __DIR__.'/includes/header.php';
try {
    $total=(int)$pdo->query("SELECT COUNT(*) FROM kunjungan")->fetchColumn();
    $hari_ini=(int)$pdo->query("SELECT COUNT(*) FROM kunjungan WHERE created_at >= CURDATE() AND created_at < CURDATE() + INTERVAL 1 DAY")->fetchColumn();
    $awal_bulan="DATE_FORMAT(CURDATE(),'%Y-%m-01')";
    $bulan_ini=(int)$pdo->query("SELECT COUNT(*) FROM kunjungan WHERE created_at >= $awal_bulan AND created_at < $awal_bulan + INTERVAL 1 MONTH")->fetchColumn();
    $unip=(int)$pdo->query("SELECT COUNT(DISTINCT ip) FROM kunjungan")->fetchColumn();
    $populer=$pdo->query("SELECT halaman, COUNT(*) AS n FROM kunjungan GROUP BY halaman ORDER BY n DESC LIMIT 5")->fetchAll();
    $mentah=$pdo->query("SELECT DATE(created_at) AS tgl, COUNT(*) AS n FROM kunjungan WHERE created_at >= CURDATE() - INTERVAL 6 DAY GROUP BY DATE(created_at)")->fetchAll();
} catch (PDOException $e) { $total=$hari_ini=$bulan_ini=$unip=0;$populer=[];$mentah=[]; }
$peta=[];foreach($mentah as $m){$peta[$m['tgl']]=(int)$m['n'];}
$grafik=[];$maks=1;
$hari=['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
for($i=6;$i>=0;$i--){$tgl=date('Y-m-d',strtotime("-$i day"));$n=$peta[$tgl]??0;$grafik[]=['tgl'=>$tgl,'n'=>$n,'label'=>$hari[(int)date('w',strtotime($tgl))]];$maks=max($maks,$n);}
$maks_populer=1;foreach($populer as $p){$maks_populer=max($maks_populer,(int)$p['n']);}
$nama_halaman=['index.php'=>'Beranda','tentang.php'=>'Tentang Kami','blog.php'=>'Blog','agenda.php'=>'Agenda','pengumuman.php'=>'Pengumuman','galeri.php'=>'Galeri','lowker.php'=>'Info Lowker','kontak.php'=>'Kontak','statistik.php'=>'Statistik'];
?>
<?php require __DIR__.'/includes/site_header.php'; ?>
<main class="container">
  <div class="page-title"><div class="eyebrow">DATA KUNJUNGAN</div><h1>Statistik kunjungan web.</h1><p class="muted">Ringkasan aktivitas pengunjung website IKADIPA.</p></div>
  <div class="stats-grid" style="margin-bottom:24px">
    <div class="stat-card"><span class="stat-label">Total kunjungan</span><strong><?=number_format($total)?></strong><small>Seluruh kunjungan tercatat</small></div>
    <div class="stat-card"><span class="stat-label">Kunjungan hari ini</span><strong><?=number_format($hari_ini)?></strong><small><?=e(tanggal_id(date('Y-m-d')))?></small></div>
    <div class="stat-card"><span class="stat-label">Kunjungan bulan ini</span><strong><?=number_format($bulan_ini)?></strong><small>Aktivitas 30 hari terakhir</small></div>
    <div class="stat-card"><span class="stat-label">Pengunjung unik</span><strong><?=number_format($unip)?></strong><small>Berdasarkan alamat IP</small></div>
  </div>
  <div class="content-grid" style="grid-template-columns:1.4fr 1fr;align-items:start">
    <div class="panel">
      <div class="panel-head"><h2>Kunjungan 7 hari terakhir</h2></div>
      <div class="chart">
        <?php foreach($grafik as $g): $tinggi=max(3,round($g['n']/$maks*100)); ?>
          <div class="chart-col"><span style="font-size:11px;color:var(--navy);font-weight:700"><?=$g['n']?></span><div class="chart-bar" style="height:<?=$tinggi?>%"></div><span class="chart-label"><?=e($g['label'])?></span></div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="panel">
      <div class="panel-head"><h2>Halaman terpopuler</h2></div>
      <?php if(!$populer): ?><p class="muted">Belum ada data kunjungan.</p><?php else: foreach($populer as $p): $lebar=max(4,round($p['n']/$maks_populer*100)); $label=$nama_halaman[$p['halaman']]??($p['halaman']?:'Lainnya'); ?>
        <div class="bar-row"><span><?=e($label)?></span><div class="bar-track"><div class="bar-fill" style="width:<?=$lebar?>%"></div></div><strong><?=(int)$p['n']?></strong></div>
      <?php endforeach; endif; ?>
    </div>
  </div>
  <p class="muted" style="margin-top:18px;font-size:11px">Data dicatat otomatis setiap kunjungan (paling banyak satu kali per sesi dalam dua menit).</p>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
