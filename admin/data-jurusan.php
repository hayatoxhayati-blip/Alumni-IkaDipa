<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_csrf();
 if(isset($_POST['delete_id'])){
  $pdo->prepare("DELETE FROM jurusan WHERE id=?")->execute([(int)$_POST['delete_id']]);flash('Jurusan dihapus.');
 }else{
  $nama=trim($_POST['nama_jurusan']??'');
  if($nama){try{$pdo->prepare("INSERT INTO jurusan(nama_jurusan) VALUES(?)")->execute([$nama]);flash('Jurusan berhasil ditambahkan.');}catch(PDOException $e){flash('Jurusan sudah ada atau gagal ditambahkan.','error');}}
 }
 header('Location: data-jurusan.php');exit;
}
$rows=$pdo->query("SELECT j.*,COUNT(a.id) jumlah FROM jurusan j LEFT JOIN alumni a ON a.jurusan_id=j.id GROUP BY j.id ORDER BY j.nama_jurusan")->fetchAll();
$page_title='Data Jurusan';$base='../';$active='jurusan';require __DIR__.'/../includes/header.php';?>
<div class="admin-shell"><?php require __DIR__.'/../includes/admin_sidebar.php';?><main class="admin-main"><div class="admin-top"><div><h1>Data jurusan</h1><p>Atur daftar program studi yang tersedia.</p></div></div><div class="admin-content"><?php show_flash();?><div class="panel"><form method="post" class="inline-form"><?php csrf_field(); ?><input class="field" name="nama_jurusan" placeholder="Nama jurusan baru..." required><button class="btn">＋ Tambah jurusan</button></form></div><div class="table-wrap"><table class="data-table"><thead><tr><th>Nama jurusan</th><th>Jumlah alumni</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['nama_jurusan'])?></td><td><?=$r['jumlah']?></td><td><form method="post"><?php csrf_field(); ?><input type="hidden" name="delete_id" value="<?=$r['id']?>"><button type="submit" class="text-link" data-confirm="Hapus jurusan ini? Alumni terkait tidak dihapus.">Hapus</button></form></td></tr><?php endforeach;?></tbody></table></div></div></main></div><?php require __DIR__.'/../includes/footer.php';?>
