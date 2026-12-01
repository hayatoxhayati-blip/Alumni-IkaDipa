<?php
require_once __DIR__.'/../includes/functions.php';
$q=trim($_GET['q']??'');$jurusan_id=(int)($_GET['jurusan']??0);
$sql="SELECT a.*,j.nama_jurusan FROM alumni a LEFT JOIN jurusan j ON j.id=a.jurusan_id WHERE a.status_verifikasi='Terverifikasi'";
$params=[];
if($q!==''){$like='%'.addcslashes($q,'%_\\').'%';$sql.=" AND (a.nama LIKE ? OR a.nim LIKE ? OR a.pekerjaan LIKE ?)";$params=[$like,$like,$like];}
if($jurusan_id){$sql.=" AND a.jurusan_id=?";$params[]=$jurusan_id;}
$sql.=" ORDER BY a.nama ASC";$st=$pdo->prepare($sql);$st->execute($params);$rows=$st->fetchAll();
$jurusans=$pdo->query("SELECT * FROM jurusan ORDER BY nama_jurusan")->fetchAll();
$page_title='Direktori Alumni';$base='../';$active='alumni';require __DIR__.'/../includes/header.php';?>
<?php require __DIR__.'/../includes/site_header.php';?>
<main class="container"><div class="page-title"><div class="eyebrow">THE PEOPLE BEHIND THE STORIES</div><h1>Direktori alumni.</h1><p class="muted">Cari teman, temukan perjalanan, dan bangun koneksi baru.</p></div><form class="searchbar" method="get"><input class="field" name="q" placeholder="Cari nama, NIM, atau pekerjaan..." value="<?=e($q)?>"><select class="field" name="jurusan" style="max-width:240px"><option value="0">Semua jurusan</option><?php foreach($jurusans as $j):?><option value="<?=$j['id']?>" <?=$jurusan_id===(int)$j['id']?'selected':''?>><?=e($j['nama_jurusan'])?></option><?php endforeach;?></select><button class="btn">Cari</button></form><div class="section-head"><p><?=count($rows)?> profil ditemukan</p><a class="text-link" href="registrasi.php">Daftarkan profil →</a></div><div class="alumni-grid"><?php foreach($rows as $a):?><article class="alumni-card"><div class="avatar"><?php if($a['foto']):?><img loading="lazy" decoding="async" src="../assets/uploads/<?=e($a['foto'])?>" alt="Foto <?=e($a['nama'])?>"><?php else:?><?=e(strtoupper(substr($a['nama'],0,1)))?><?php endif;?></div><div class="alumni-info"><h3><?=e($a['nama'])?></h3><p class="muted"><?=e($a['nama_jurusan']??'Jurusan belum diisi')?> · <?=e($a['tahun_lulus']??'-')?></p><?php if($a['pekerjaan']):?><span class="tag"><?=e($a['pekerjaan'])?></span><?php endif;?><p><a class="text-link" href="detail.php?id=<?=$a['id']?>">Lihat profil →</a></p></div></article><?php endforeach;?></div><?php if(!$rows):?><div class="panel empty">Belum ada profil yang cocok dengan pencarianmu.</div><?php endif;?></main>
<?php require __DIR__.'/../includes/footer.php';?>
