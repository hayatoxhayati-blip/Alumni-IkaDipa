<aside class="sidebar">
<a class="brand" href="dashboard.php"><img class="brand-logo" src="../assets/images/logo-ikadipa.png" alt="IKADIPA - Ikatan Alumni STMIK Dipanegara"><span class="brand-caption"><strong>IKADIPA</strong><small>IKATAN ALUMNI STMIK DIPANEGARA</small></span></a>
<nav class="side-nav">
<div class="nav-caption">WORKSPACE</div>
<a href="dashboard.php" class="<?= ($active??'')==='dashboard'?'active':'' ?>">▦ <span>Dashboard</span></a>
<a href="data-alumni.php" class="<?= ($active??'')==='alumni'?'active':'' ?>">♙ <span>Data Alumni</span></a>
<a href="data-jurusan.php" class="<?= ($active??'')==='jurusan'?'active':'' ?>">▤ <span>Data Jurusan</span></a>
<a href="laporan.php" class="<?= ($active??'')==='laporan'?'active':'' ?>">▧ <span>Laporan</span></a>
<div class="nav-caption">AKUN</div><a href="pengaturan.php">⚙ <span>Pengaturan</span></a><form id="logout-form" method="post" action="../logout.php" class="logout-form"><?php csrf_field(); ?><button type="submit">↪ <span>Keluar</span></button></form>
</nav>
<div class="sidebar-note"><span class="note-dot"></span> Database alumni terkelola<br><small>Portal IKADIPA</small></div>
</aside>
