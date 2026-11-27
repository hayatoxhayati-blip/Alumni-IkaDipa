<?php
require_once __DIR__.'/includes/functions.php';
if(is_admin()){header('Location: admin/dashboard.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_csrf();
 $username=trim($_POST['username']??'');$password=$_POST['password']??'';
 $st=$pdo->prepare("SELECT * FROM admin WHERE username=? LIMIT 1");$st->execute([$username]);$admin=$st->fetch();
 if($admin && password_verify($password,$admin['password'])){session_regenerate_id(true);$_SESSION['admin_id']=$admin['id'];$_SESSION['admin_name']=$admin['nama'];header('Location: admin/dashboard.php');exit;}
 $error='Username atau password tidak sesuai.';
}
$page_title='Login Admin';$base='';require __DIR__.'/includes/header.php'; ?>
<div class="auth-page"><div class="auth-card"><a class="brand" href="index.php"><img class="brand-logo" src="assets/images/logo-ikadipa.png" alt="IKADIPA - Ikatan Alumni STMIK Dipanegara"><span class="brand-caption"><strong>IKADIPA</strong><small>IKATAN ALUMNI STMIK DIPANEGARA</small></span></a><h1>Selamat datang.</h1><p class="muted">Masuk untuk mengelola data komunitas alumni.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><?php csrf_field(); ?><div class="form-group"><label>Username</label><input class="field" name="username" required autofocus></div><div class="form-group"><label>Password</label><input class="field" type="password" name="password" required></div><button class="btn" type="submit">Masuk ke dashboard ↗</button></form><p class="muted" style="font-size:11px;margin-top:20px">Kembali ke <a class="text-link" href="index.php">halaman utama</a></p></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
