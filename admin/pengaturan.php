<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
$st=$pdo->prepare("SELECT * FROM admin WHERE id=?");$st->execute([$_SESSION['admin_id']]);$admin=$st->fetch();
if(!$admin){session_destroy();header('Location: '.app_url('login.php'));exit;}
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_csrf();
 $nama=trim($_POST['nama']??'');$password=$_POST['password']??'';
 if($nama){$pdo->prepare("UPDATE admin SET nama=? WHERE id=?")->execute([$nama,$_SESSION['admin_id']]);$_SESSION['admin_name']=$nama;}
 if($password!==''){
  if(strlen($password)<8)$message='Password minimal 8 karakter.';
  else{$pdo->prepare("UPDATE admin SET password=? WHERE id=?")->execute([password_hash($password,PASSWORD_DEFAULT),$_SESSION['admin_id']]);$message='Profil dan password diperbarui.';}
 }
 if(!$message)$message='Profil diperbarui.';
 $st->execute([$_SESSION['admin_id']]);$admin=$st->fetch();
}
$page_title='Pengaturan';$base='../';$active='';require __DIR__.'/../includes/header.php';?>
<div class="admin-shell"><?php require __DIR__.'/../includes/admin_sidebar.php';?><main class="admin-main"><div class="admin-top"><div><h1>Pengaturan akun</h1><p>Perbarui nama dan kata sandi administrator.</p></div></div><div class="admin-content"><div class="panel" style="max-width:600px"><?php if($message):?><div class="alert"><?=e($message)?></div><?php endif;?><form method="post"><?php csrf_field(); ?><div class="form-group"><label>Nama admin</label><input class="field" name="nama" value="<?=e($admin['nama'])?>" required></div><div class="form-group" style="margin-top:15px"><label>Password baru (kosongkan jika tidak diubah)</label><input class="field" type="password" name="password" minlength="8"></div><button class="btn" style="margin-top:18px">Simpan perubahan</button></form></div></div></main></div><?php require __DIR__.'/../includes/footer.php';?>
