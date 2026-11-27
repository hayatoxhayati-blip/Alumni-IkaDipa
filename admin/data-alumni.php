<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_csrf();
 $target=(int)($_POST['id']??0);$action=$_POST['action']??'';
 if($target){
  if($action==='verify'){$pdo->prepare("UPDATE alumni SET status_verifikasi='Terverifikasi' WHERE id=?")->execute([$target]);flash('Profil alumni berhasil diverifikasi.');}
  elseif($action==='delete'){
   $f=$pdo->prepare("SELECT foto FROM alumni WHERE id=?");$f->execute([$target]);$foto=$f->fetchColumn();
   $pdo->prepare("DELETE FROM alumni WHERE id=?")->execute([$target]);delete_photo($foto);
   flash('Data alumni berhasil dihapus.');
  }
 }
 header('Location: data-alumni.php');exit;
}
$q=trim($_GET['q']??'');$like='%'.addcslashes($q,'%_\\').'%';$st=$pdo->prepare("SELECT a.*,j.nama_jurusan FROM alumni a LEFT JOIN jurusan j ON j.id=a.jurusan_id WHERE a.nama LIKE ? OR a.nim LIKE ? ORDER BY a.created_at DESC");$st->execute([$like,$like]);$rows=$st->fetchAll();
$page_title='Data Alumni';$base='../';$active='alumni';require __DIR__.'/../includes/header.php';?>
<div class="admin-shell"><?php require __DIR__.'/../includes/admin_sidebar.php';?><main class="admin-main"><div class="admin-top"><div><h1>Data alumni</h1><p>Kelola profil dan verifikasi pendaftaran alumni.</p></div><a class="btn" href="tambah-alumni.php">＋ Tambah alumni</a></div><div class="admin-content"><?php show_flash();?><div class="panel"><form class="inline-form" method="get"><input class="field" name="q" value="<?=e($q)?>" placeholder="Cari nama atau NIM"><button class="btn btn-small">Cari</button></form></div><div class="table-wrap"><table class="data-table"><thead><tr><th>Nama / NIM</th><th>Program studi</th><th>Lulus</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $a):?><tr><td><strong><?=e($a['nama'])?></strong><br><small class="muted"><?=e($a['nim'])?></small></td><td><?=e($a['nama_jurusan']??'-')?></td><td><?=e($a['tahun_lulus']??'-')?></td><td><span class="tag"><?=e($a['status_verifikasi'])?></span></td><td><div class="actions"><?php if($a['status_verifikasi']==='Menunggu'):?><form method="post"><?php csrf_field(); ?><input type="hidden" name="action" value="verify"><input type="hidden" name="id" value="<?=$a['id']?>"><button type="submit" class="text-link">Verifikasi</button></form><?php endif;?><a class="text-link" href="edit-alumni.php?id=<?=$a['id']?>">Edit</a><form method="post"><?php csrf_field(); ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$a['id']?>"><button type="submit" class="text-link" data-confirm="Hapus data alumni ini?">Hapus</button></form></div></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="5" class="empty">Data tidak ditemukan.</td></tr><?php endif;?></tbody></table></div></div></main></div><?php require __DIR__.'/../includes/footer.php';?>
