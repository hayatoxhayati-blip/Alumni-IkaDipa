<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Kontak';$base='';$active='kontak';
require __DIR__.'/includes/header.php';
$pesan='';$sukses=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_csrf();
    $nama=trim($_POST['nama']??'');$email=trim($_POST['email']??'');
    $subjek=trim($_POST['subjek']??'');$isi=trim($_POST['pesan']??'');
    if ($nama==='' || $email==='' || $isi==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) {
        $pesan='Lengkapi nama, email yang valid, dan isi pesan.';
    } elseif (!empty($_SESSION['kontak_terakhir']) && time()-(int)$_SESSION['kontak_terakhir'] < 30) {
        $pesan='Tunggu sekitar 30 detik sebelum mengirim pesan lagi.';
    } else {
        try {
            $st=$pdo->prepare("INSERT INTO pesan_kontak (nama,email,subjek,pesan,created_at) VALUES (?,?,?,?,NOW())");
            $st->execute([$nama,$email,$subjek,$isi]);
            $_SESSION['kontak_terakhir']=time();
            $sukses=true;$pesan='Terima kasih! Pesan Anda sudah terkirim. Pengurus akan segera menindaklanjuti.';
        } catch (PDOException $e) { $pesan='Pesan gagal dikirim. Silakan coba lagi nanti.'; }
    }
}
$alamat=konten('kontak_alamat','Jl. Dipanegara No. 1, Makassar, Sulawesi Selatan');
$email=konten('kontak_email','ikadipa@example.com');
$telepon=konten('kontak_telepon','0811-0000-0000');
$jam=konten('kontak_jam','Senin – Jumat, 08.00 – 16.00 WITA');
$wa_tautan=wa_admin_link();
$ig=konten('medsos_instagram','');$fb=konten('medsos_facebook','');$tt=konten('medsos_tiktok','');
?>
<?php require __DIR__.'/includes/site_header.php'; ?>
<main class="container">
  <div class="page-title"><div class="eyebrow">HUBUNGI KAMI</div><h1>Kontak.</h1><p class="muted">Ada pertanyaan, usulan, atau kerja sama? Kirim pesan kepada pengurus IKADIPA.</p></div>
  <div class="kontak-grid">
    <div class="info-list">
      <div><small>Alamat</small><strong><?=e($alamat)?></strong></div>
      <div><small>Email</small><strong><?=e($email)?></strong></div>
      <div><small>Telepon</small><strong><?=e($telepon)?></strong></div>
      <div><small>WhatsApp</small><strong><?php if($wa_tautan): ?><a class="text-link" href="<?=e($wa_tautan)?>" target="_blank" rel="noopener">Chat admin sekarang ↗</a><?php else: ?>Belum diatur<?php endif; ?></strong></div>
      <div><small>Media sosial</small><strong><?php if($ig||$fb||$tt): ?><?php if($ig): ?><a class="text-link" href="<?=e($ig)?>" target="_blank" rel="noopener">Instagram ↗</a><?php endif; ?><?php if($fb): ?> · <a class="text-link" href="<?=e($fb)?>" target="_blank" rel="noopener">Facebook ↗</a><?php endif; ?><?php if($tt): ?> · <a class="text-link" href="<?=e($tt)?>" target="_blank" rel="noopener">TikTok ↗</a><?php endif; ?><?php else: ?>Belum diatur<?php endif; ?></strong></div>
      <div><small>Jam operasional</small><strong><?=e($jam)?></strong></div>
    </div>
    <div class="panel">
      <h2 style="color:var(--navy);font-size:19px;margin:0 0 16px">Kirim pesan</h2>
      <?php if($pesan): ?><div class="alert <?=$sukses?'':'error'?>"><?=e($pesan)?></div><?php endif; ?>
      <form method="post">
        <?php csrf_field(); ?>
        <div class="form-grid">
          <div class="form-group"><label>Nama lengkap</label><input class="field" name="nama" value="<?=e($_POST['nama']??'')?>" required></div>
          <div class="form-group"><label>Email</label><input class="field" type="email" name="email" value="<?=e($_POST['email']??'')?>" required></div>
          <div class="form-group full"><label>Subjek</label><input class="field" name="subjek" value="<?=e($_POST['subjek']??'')?>" placeholder="Contoh: Pertanyaan keanggotaan"></div>
          <div class="form-group full"><label>Pesan</label><textarea class="field" name="pesan" rows="6" required><?=e($_POST['pesan']??'')?></textarea></div>
        </div>
        <button class="btn" style="margin-top:18px">Kirim pesan ↗</button>
        <?php if($wa_tautan): ?><a class="btn btn-light" style="margin-top:18px" href="<?=e($wa_tautan)?>" target="_blank" rel="noopener">Chat via WhatsApp ↗</a><?php endif; ?>
      </form>
    </div>
  </div>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
