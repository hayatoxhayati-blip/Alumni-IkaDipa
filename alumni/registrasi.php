<?php
require_once __DIR__.'/../includes/functions.php';
$jurusans=$pdo->query("SELECT * FROM jurusan ORDER BY nama_jurusan")->fetchAll();$error='';$success=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_csrf();
 $nim=trim($_POST['nim']??'');$nama=trim($_POST['nama']??'');$email=trim($_POST['email']??'');
 $jk=post_value('jenis_kelamin');
 if($jk!==null && !in_array($jk,['Laki-laki','Perempuan'],true))$jk=null;
 if(!$nim||!$nama){$error='NIM dan nama wajib diisi.';}elseif($email && !filter_var($email,FILTER_VALIDATE_EMAIL)){$error='Format email tidak valid.';}else{
 try{$st=$pdo->prepare("INSERT INTO alumni(nim,nama,jenis_kelamin,email,telepon,alamat,jurusan_id,tahun_masuk,tahun_lulus,pekerjaan,perusahaan,status_verifikasi) VALUES(?,?,?,?,?,?,?,?,?,?,?,'Menunggu')");
 $st->execute([$nim,$nama,$jk,$email?:null,post_value('telepon'),post_value('alamat'),post_value('jurusan_id'),post_value('tahun_masuk'),post_value('tahun_lulus'),post_value('pekerjaan'),post_value('perusahaan')]);$success=true;
 }catch(PDOException $e){$error=$e->getCode()==='23000'?'NIM tersebut sudah terdaftar.':'Pendaftaran gagal. Periksa kembali data.';}
 }
}
$page_title='Registrasi Alumni';$base='../';require __DIR__.'/../includes/header.php';?>
<header class="site-header"><div class="container header-inner"><a class="brand" href="../index.php"><span class="brand-mark">A</span><span>alumni<span class="brand-light">connect</span><small>ALUMNI NETWORK</small></span></a><nav class="main-nav"><a href="../index.php">Beranda</a><a href="index.php">Direktori Alumni</a><a class="btn btn-small" href="../login.php">Login Admin ↗</a></nav></div></header>
<main class="container"><div class="page-title"><div class="eyebrow">JOIN THE NETWORK</div><h1>Perbarui cerita perjalananmu.</h1><p class="muted">Lengkapi informasi berikut. Profil akan tampil setelah diverifikasi admin.</p></div><div class="form-wrap panel"><?php if($success):?><div class="alert">Pendaftaran berhasil dikirim. Profil menunggu verifikasi administrator.</div><a class="btn" href="index.php">Kembali ke direktori</a><?php else:?><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><?php csrf_field(); ?><div class="form-grid">
<div class="form-group"><label>NIM / NIS *</label><input class="field" name="nim" required value="<?=e($_POST['nim']??'')?>"></div><div class="form-group"><label>Nama lengkap *</label><input class="field" name="nama" required value="<?=e($_POST['nama']??'')?>"></div>
<div class="form-group"><label>Jenis kelamin</label><select class="field" name="jenis_kelamin"><option value="">Pilih</option><option>Laki-laki</option><option>Perempuan</option></select></div><div class="form-group"><label>Email</label><input class="field" type="email" name="email"></div>
<div class="form-group"><label>Nomor telepon</label><input class="field" name="telepon"></div><div class="form-group"><label>Program studi</label><select class="field" name="jurusan_id"><option value="">Pilih jurusan</option><?php foreach($jurusans as $j):?><option value="<?=$j['id']?>"><?=e($j['nama_jurusan'])?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Tahun masuk</label><input class="field" type="number" name="tahun_masuk" min="1950" max="<?=date('Y')?>"></div><div class="form-group"><label>Tahun lulus</label><input class="field" type="number" name="tahun_lulus" min="1950" max="<?=date('Y')+5?>"></div>
<div class="form-group"><label>Pekerjaan saat ini</label><input class="field" name="pekerjaan"></div><div class="form-group"><label>Perusahaan / instansi</label><input class="field" name="perusahaan"></div>
<div class="form-group full"><label>Alamat</label><textarea class="field" name="alamat" rows="3"></textarea></div>
<div class="form-group full"><button class="btn" type="submit">Kirim pendaftaran ↗</button></div></div></form><?php endif;?></div></main>
<?php require __DIR__.'/../includes/footer.php';?>
