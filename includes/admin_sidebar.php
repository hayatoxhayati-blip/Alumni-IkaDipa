<aside class="sidebar">
<a class="brand" href="dashboard.php"><img class="brand-logo" src="../assets/images/logo-ikadipa.png" alt="IKADIPA - Ikatan Alumni STMIK Dipanegara"><span class="brand-caption"><strong class="ikadipa-title">
    <span>IKA</span><span>DIPA</span>
</strong><small>IKATAN ALUMNI STMIK DIPANEGARA</small></span></a>
<nav class="side-nav">
<div class="nav-caption">WORKSPACE</div>
<a href="dashboard.php" class="<?= ($active??'')==='dashboard'?'active':'' ?>">▦ <span>Dashboard</span></a>
<a href="data-alumni.php" class="<?= ($active??'')==='alumni'?'active':'' ?>">♙ <span>Data Alumni</span></a>
<a href="data-jurusan.php" class="<?= ($active??'')==='jurusan'?'active':'' ?>">▤ <span>Data Jurusan</span></a>
<a href="laporan.php" class="<?= ($active??'')==='laporan'?'active':'' ?>">▧ <span>Laporan</span></a>
<div class="nav-caption">KONTEN WEBSITE</div>
<a href="konten.php?tipe=sambutan" class="<?= ($active??'')==='konten'&&($tipe??'')==='sambutan'?'active':'' ?>">✉ <span>Sambutan</span></a>
<a href="konten.php?tipe=struktur" class="<?= ($active??'')==='konten'&&($tipe??'')==='struktur'?'active':'' ?>">♙ <span>Struktur Pengurus</span></a>
<a href="konten.php?tipe=blog" class="<?= ($active??'')==='konten'&&($tipe??'')==='blog'?'active':'' ?>">✎ <span>Blog</span></a>
<a href="konten.php?tipe=agenda" class="<?= ($active??'')==='konten'&&($tipe??'')==='agenda'?'active':'' ?>">▦ <span>Agenda</span></a>
<a href="konten.php?tipe=pengumuman" class="<?= ($active??'')==='konten'&&($tipe??'')==='pengumuman'?'active':'' ?>">! <span>Pengumuman</span></a>
<a href="konten.php?tipe=galeri" class="<?= ($active??'')==='konten'&&($tipe??'')==='galeri'?'active':'' ?>">▣ <span>Galeri Foto & Video</span></a>
<a href="konten.php?tipe=lowker" class="<?= ($active??'')==='konten'&&($tipe??'')==='lowker'?'active':'' ?>">↗ <span>Info Lowker</span></a>
<a href="konten.php?tipe=visimisi" class="<?= ($active??'')==='konten'&&($tipe??'')==='visimisi'?'active':'' ?>">◎ <span>Visi & Misi</span></a>
<a href="konten.php?tipe=kontakinfo" class="<?= ($active??'')==='konten'&&($tipe??'')==='kontakinfo'?'active':'' ?>">☎ <span>Info Kontak</span></a>
<a href="pesan.php" class="<?= ($active??'')==='pesan'?'active':'' ?>">✉ <span>Pesan Masuk</span></a>
<a href="../statistik.php">▤ <span>Statistik Web</span></a>
<div class="nav-caption">AKUN</div><a href="pengaturan.php">⚙ <span>Pengaturan</span></a><form id="logout-form" method="post" action="../logout.php" class="logout-form"><?php csrf_field(); ?><button type="submit">↪ <span>Keluar</span></button></form>
</nav>
<div class="sidebar-note"><span class="note-dot"></span> Database alumni terkelola<br><small>Portal IKADIPA</small></div>
</aside>
