<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
$id=(int)($_GET['id']??0);$st=$pdo->prepare("SELECT * FROM alumni WHERE id=?");$st->execute([$id]);$a=$st->fetch();
if(!$a){http_response_code(404);exit('Data alumni tidak ditemukan.');}
$jurusans=$pdo->query("SELECT * FROM jurusan ORDER BY nama_jurusan")->fetchAll();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_csrf();
 $oldFoto=$a['foto']??null;
 $a=array_merge($a,$_POST);
 $nim=trim($_POST['nim']??'');$nama=trim($_POST['nama']??'');
 $jk=post_value('jenis_kelamin');
 if($jk!==null && !in_array($jk,['Laki-laki','Perempuan'],true))$jk=null;
 $status=post_value('status_verifikasi');
 if(!in_array($status,['Terverifikasi','Menunggu'],true))$status=$a['status_verifikasi'];
 if($nim===''||$nama==='')$error='NIM dan nama wajib diisi.';
 if(!$error){[$foto,$uploadError]=handle_photo_upload('foto',$oldFoto);if($uploadError)$error=$uploadError;}
 if(!$error){try{$st=$pdo->prepare("UPDATE alumni SET nim=?,nama=?,jenis_kelamin=?,email=?,telepon=?,alamat=?,jurusan_id=?,tahun_masuk=?,tahun_lulus=?,pekerjaan=?,perusahaan=?,foto=?,status_verifikasi=? WHERE id=?");$st->execute([$nim,$nama,$jk,post_value('email'),post_value('telepon'),post_value('alamat'),post_value('jurusan_id'),post_value('tahun_masuk'),post_value('tahun_lulus'),post_value('pekerjaan'),post_value('perusahaan'),$foto,$status,$id]);if($foto&&$foto!==$oldFoto)delete_photo($oldFoto);flash('Data alumni berhasil diperbarui.');header('Location: data-alumni.php');exit;}catch(PDOException $e){$error='Gagal memperbarui. Periksa NIM dan data lainnya.';}}
}
$page_title='Edit Alumni';$base='../';$active='alumni';require __DIR__.'/../includes/header.php';?>
<div class="admin-shell"><?php require __DIR__.'/../includes/admin_sidebar.php';?><main class="admin-main"><div class="admin-top"><div><h1>Edit alumni</h1><p>Perbarui informasi profil alumni.</p></div></div><div class="admin-content"><div class="panel"><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><?php if($a['foto']):?><p>Foto saat ini: <img src="../assets/uploads/<?=e($a['foto'])?>" style="width:65px;height:65px;object-fit:cover;border-radius:12px"></p><?php endif;?><form method="post" enctype="multipart/form-data"><?php csrf_field(); ?><div class="form-grid">
<div class="form-group"><label>NIM / NIS *</label><input class="field" name="nim" required value="<?=e($a['nim']??'')?>"></div>
<div class="form-group"><label>Nama lengkap *</label><input class="field" name="nama" required value="<?=e($a['nama']??'')?>"></div>
<div class="form-group"><label>Jenis kelamin</label><select class="field" name="jenis_kelamin"><option value="">Pilih</option><?php foreach(['Laki-laki','Perempuan'] as $g):?><option value="<?=$g?>" <?=($a['jenis_kelamin']??'')===$g?'selected':''?>><?=$g?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Email</label><input class="field" type="email" name="email" value="<?=e($a['email']??'')?>"></div>
<div class="form-group"><label>Telepon</label><input class="field" name="telepon" value="<?=e($a['telepon']??'')?>"></div>
<div class="form-group"><label>Jurusan</label><select class="field" name="jurusan_id"><option value="">Pilih jurusan</option><?php foreach($jurusans as $j):?><option value="<?=$j['id']?>" <?=((string)($a['jurusan_id']??''))===(string)$j['id']?'selected':''?>><?=e($j['nama_jurusan'])?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Tahun masuk</label><input class="field" type="number" name="tahun_masuk" value="<?=e($a['tahun_masuk']??'')?>"></div>
<div class="form-group"><label>Tahun lulus</label><input class="field" type="number" name="tahun_lulus" value="<?=e($a['tahun_lulus']??'')?>"></div>
<div class="form-group"><label>Pekerjaan</label><input class="field" name="pekerjaan" value="<?=e($a['pekerjaan']??'')?>"></div>
<div class="form-group"><label>Perusahaan</label><input class="field" name="perusahaan" value="<?=e($a['perusahaan']??'')?>"></div>
<div class="form-group full"><label>Alamat</label><textarea class="field" name="alamat" rows="3"><?=e($a['alamat']??'')?></textarea></div>
<div class="form-group"><label>Status verifikasi</label><select class="field" name="status_verifikasi"><option <?=($a['status_verifikasi']??'Terverifikasi')==='Terverifikasi'?'selected':''?>>Terverifikasi</option><option <?=($a['status_verifikasi']??'')==='Menunggu'?'selected':''?>>Menunggu</option></select></div>
<div class="form-group"><label>Foto profil (opsional)</label><input class="field" type="file" name="foto" accept="image/jpeg,image/png,image/webp"></div>
<div class="form-group full"><button class="btn" type="submit">Simpan data ↗</button> <a class="btn btn-light" href="data-alumni.php">Batal</a></div></div></form></div></div></main></div><?php require __DIR__.'/../includes/footer.php';?>
