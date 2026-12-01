<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Blog';$base='';$active='blog';
require __DIR__.'/includes/header.php';
$id=(int)($_GET['id']??0);$q=trim($_GET['q']??'');
try {
    if ($id) {
        $st=$pdo->prepare("SELECT * FROM blog WHERE id=?");$st->execute([$id]);$artikel=$st->fetch();
    } else { $artikel=null; }
    if (!$id) {
        $sql="SELECT * FROM blog";$params=[];
        if ($q!=='') { $sql.=" WHERE judul LIKE ? OR ringkasan LIKE ? OR isi LIKE ?"; $params=["%$q%","%$q%","%$q%"]; }
        $sql.=" ORDER BY created_at DESC";
        $st=$pdo->prepare($sql);$st->execute($params);$posts=$st->fetchAll();
    } else { $posts=[]; }
} catch (PDOException $e) { $artikel=null;$posts=[]; }
?>
<?php require __DIR__.'/includes/site_header.php'; ?>
<main class="container">
  <?php if($id && $artikel): ?>
    <article class="article" style="padding:10px 0 60px">
      <a class="text-link balik" href="blog.php">← Kembali ke blog</a>
      <div class="eyebrow" style="margin-top:20px">ARTIKEL · <?=e(tanggal_id($artikel['created_at']))?></div>
      <h1><?=e($artikel['judul'])?></h1>
      <p class="muted">Oleh <?=e($artikel['penulis']?:'IKADIPA')?></p>
      <?php if($artikel['gambar']): ?><img class="article-img" loading="lazy" decoding="async" src="assets/uploads/<?=e($artikel['gambar'])?>" alt="<?=e($artikel['judul'])?>"><?php endif; ?>
      <div class="isi prose"><?=e($artikel['isi'])?></div>
    </article>
  <?php elseif($id): ?>
    <div class="page-title"><h1>Artikel tidak ditemukan.</h1></div><div class="panel empty"><a class="text-link" href="blog.php">Kembali ke daftar artikel →</a></div>
  <?php else: ?>
    <div class="page-title"><div class="eyebrow">CERITA KOMUNITAS</div><h1>Blog alumni.</h1><p class="muted">Cerita, inspirasi, dan kabar dari keluarga besar IKADIPA.</p></div>
    <form class="searchbar" method="get"><input class="field" name="q" placeholder="Cari artikel..." value="<?=e($q)?>"><button class="btn">Cari</button><?php if($q!==''): ?><a class="btn btn-light" href="blog.php">Reset</a><?php endif; ?></form>
    <?php if(!$posts): ?>
      <div class="panel empty">Belum ada artikel yang ditampilkan.</div>
    <?php else: ?>
      <div class="content-grid">
        <?php foreach($posts as $p): ?>
          <article class="content-card">
            <div class="card-media"><?php if($p['gambar']): ?><img loading="lazy" decoding="async" src="assets/uploads/<?=e($p['gambar'])?>" alt="<?=e($p['judul'])?>"><?php else: ?>✎<?php endif; ?></div>
            <div class="card-body">
              <h3><?=e($p['judul'])?></h3>
              <p><?=e(ringkas($p['ringkasan']?:$p['isi'],135))?></p>
              <div class="card-meta"><span><?=e(tanggal_id($p['created_at']))?></span><span>· <?=e($p['penulis']?:'IKADIPA')?></span></div>
              <p style="margin-top:12px"><a class="text-link" href="blog.php?id=<?=$p['id']?>">Baca artikel →</a></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
