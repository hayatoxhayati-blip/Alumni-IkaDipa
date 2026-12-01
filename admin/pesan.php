<?php
require_once __DIR__.'/../includes/functions.php';
require_admin();
$pesan='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    require_csrf();
    if(isset($_POST['baca'])){
        $id=(int)$_POST['baca'];
        $pdo->prepare("UPDATE pesan_kontak SET dibaca=1 WHERE id=?")->execute([$id]);
        header('Location: pesan.php?baca='.$id);
        exit;
    }
    if(isset($_POST['hapus'])){
        $id=(int)$_POST['hapus'];
        $pdo->prepare("DELETE FROM pesan_kontak WHERE id=?")->execute([$id]);
        $pesan='Pesan berhasil dihapus.';
    }
}
try {
    $semua=$pdo->query("SELECT * FROM pesan_kontak ORDER BY created_at DESC")->fetchAll();
    $detail=null;
    if(isset($_GET['baca'])){
        $st=$pdo->prepare("SELECT * FROM pesan_kontak WHERE id=?");$st->execute([(int)$_GET['baca']]);$detail=$st->fetch();
    }
} catch(PDOException $e){$semua=[];$detail=null;}
$belum=0;foreach($semua as $p){if(!$p['dibaca'])$belum++;}
$page_title='Pesan Masuk';$base='../';$active='pesan';
require __DIR__.'/../includes/header.php';
?>
<div class="admin-shell">
<?php require __DIR__.'/../includes/admin_sidebar.php'; ?>
<main class="admin-main">
  <div class="admin-top"><div><h1>Pesan masuk</h1><p><?=$belum?> pesan belum dibaca dari formulir kontak.</p></div></div>
  <div class="admin-content"><?php if($pesan):?><div class="alert"><?=e($pesan)?></div><?php endif;?>
    <?php if($detail): ?>
      <div class="panel" style="max-width:820px">
        <div class="panel-head"><h2><?=e($detail['subjek']?:'(Tanpa subjek)')?></h2><a class="text-link" href="pesan.php">← Kembali ke daftar</a></div>
        <p class="muted">Dari <strong><?=e($detail['nama'])?></strong> &lt;<?=e($detail['email'])?>&gt; · <?=e(tanggal_id($detail['created_at'],true))?></p>
        <div class="prose panel" style="background:#f8f7f1;border:0;margin-top:14px"><?=e($detail['pesan'])?></div>
        <a class="btn btn-small" href="mailto:<?=e($detail['email'])?>">Balas via email ↗</a>
      </div>
    <?php endif; ?>
    <div class="panel">
      <div class="panel-head"><h2>Daftar pesan</h2></div>
      <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Nama</th><th>Email</th><th>Subjek</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach($semua as $p): ?>
            <tr>
              <td><strong><?=e($p['nama'])?></strong></td><td><?=e($p['email'])?></td><td><?=e($p['subjek']?:'-')?></td>
              <td><?=e(tanggal_id($p['created_at']))?></td>
              <td><span class="badge <?=$p['dibaca']?'':'terra'?>"><?=$p['dibaca']?'Dibaca':'Baru'?></span></td>
              <td><div class="actions"><form method="post" style="display:inline"><?php csrf_field(); ?><input type="hidden" name="baca" value="<?=$p['id']?>"><button type="submit" class="text-link">Lihat</button></form><form method="post" style="display:inline"><?php csrf_field(); ?><input type="hidden" name="hapus" value="<?=$p['id']?>"><button type="submit" class="text-link" data-confirm="Yakin ingin menghapus pesan ini?">Hapus</button></form></div></td>
            </tr>
          <?php endforeach; ?>
          <?php if(!$semua):?><tr><td colspan="6" class="empty">Belum ada pesan masuk.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</main>
</div>
<?php require __DIR__.'/../includes/footer.php'; ?>
