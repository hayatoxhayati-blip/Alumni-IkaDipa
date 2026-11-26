<?php
require_once __DIR__.'/config/database.php';
$check=$pdo->query("SELECT COUNT(*) FROM admin")->fetchColumn();
if(!$check){
 $stmt=$pdo->prepare("INSERT INTO admin(nama,username,password) VALUES(?,?,?)");
 $stmt->execute(['Administrator','admin',password_hash('admin123',PASSWORD_DEFAULT)]);
 echo "Akun admin berhasil dibuat.<br>Username: admin<br>Password: admin123<br><strong>Segera hapus file setup.php setelah selesai.</strong>";
}else echo "Akun admin sudah tersedia. Demi keamanan, hapus file setup.php.";
