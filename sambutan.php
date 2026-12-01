<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Sambutan';$base='';$active='sambutan';
require __DIR__.'/includes/header.php';

$judul=konten('sambutan_judul','Sambutan Ketua Umum IKADIPA');
$isi=konten('sambutan_isi',"Assalamu'alaikum warahmatullahi wabarakatuh,\n\nKepada seluruh alumni STMIK Dipanegara, semoga kita senantiasa dalam keadaan sehat dan dilimpahi keberkahan. IKADIPA hadir sebagai rumah bersama untuk merawat jejaring yang telah terjalin sejak masa kuliah, sekaligus menjadi jembatan kolaborasi bagi kemajuan bersama.\n\nMari kita manfaatkan ruang ini untuk saling mendukung, berbagi inspirasi, dan membuka peluang baru. Dukungan setiap alumni adalah kekuatan bagi komunitas kita.\n\nWassalamu'alaikum warahmatullahi wabarakatuh.");
$nama=konten('sambutan_nama','Ketua Umum IKADIPA');
$jabatan=konten('sambutan_jabatan','Ketua Umum');
$foto=konten('sambutan_foto','');

if ($nama === 'Ketua Umum IKADIPA' || !$foto) {
    try {
        $ketua=$pdo->query("SELECT * FROM struktur_organisasi WHERE jabatan LIKE '%Ketua%' ORDER BY urutan ASC, id ASC LIMIT 1")->fetch();
        if ($ketua) {
            if ($nama === 'Ketua Umum IKADIPA' && $ketua['nama']) $nama=$ketua['nama'];
            if (!$foto && $ketua['foto']) $foto=$ketua['foto'];
        }
    } catch (PDOException $e) {}
}
?>
<?php require __DIR__.'/includes/site_header.php'; ?>
<main class="container">
  <div class="page-title"><div class="eyebrow">TENTANG KAMI</div><h1><?=e($judul)?></h1><p class="muted">Sepatah kata dari pengurus untuk keluarga besar alumni.</p></div>
  <div class="sambutan panel" style="padding:32px">
    <div>
      <?php if($foto): ?><img class="foto" loading="lazy" decoding="async" src="assets/uploads/<?=e($foto)?>" alt="Foto <?=e($nama)?>"><?php else: ?><div class="foto avatar" style="border-radius:18px">IKA</div><?php endif; ?>
    </div>
    <div>
      <blockquote class="prose"><?=e($isi)?></blockquote>
      <div class="ttd"><?=e($nama)?><small><?=e($jabatan)?></small></div>
      <div style="margin-top:28px;display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-small" href="struktur.php">Lihat struktur kepengurusan →</a>
        <a class="btn btn-light btn-small" href="tentang.php">Kembali ke Tentang Kami</a>
      </div>
    </div>
  </div>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
