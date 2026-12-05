<?php
require_once __DIR__.'/../includes/functions.php';
require_admin();

/** Konfigurasi semua jenis konten yang dikelola dari satu halaman. */
$konfigurasi = [
    'sambutan' => [
        'label' => 'Sambutan', 'tabel' => null, 'satuan' => true,
        'petunjuk' => 'Isi sambutan ketua umum yang ditampilkan di halaman Sambutan.',
        'kunci' => [
            'sambutan_judul'  => ['label'=>'Judul sambutan','type'=>'text','required'=>true],
            'sambutan_isi'    => ['label'=>'Isi sambutan','type'=>'textarea','rows'=>9,'required'=>true],
            'sambutan_nama'   => ['label'=>'Nama penandatangan','type'=>'text'],
            'sambutan_jabatan'=> ['label'=>'Jabatan','type'=>'text'],
            'sambutan_foto'   => ['label'=>'Foto pengurus (upload/new)','type'=>'file'],
        ],
    ],
    'visimisi' => [
        'label' => 'Visi & Misi', 'tabel' => null, 'satuan' => true,
        'petunjuk' => 'Tampil di halaman Tentang Kami.',
        'kunci' => [
            'visi' => ['label'=>'Visi','type'=>'textarea','rows'=>4],
            'misi' => ['label'=>'Misi','type'=>'textarea','rows'=>4],
        ],
    ],
    'kontakinfo' => [
        'label' => 'Info Kontak', 'tabel' => null, 'satuan' => true,
        'petunjuk' => 'Informasi kontak yang tampil di halaman Kontak.',
        'kunci' => [
            'kontak_alamat'  => ['label'=>'Alamat','type'=>'textarea','rows'=>2],
            'kontak_email'   => ['label'=>'Email','type'=>'text'],
            'kontak_telepon' => ['label'=>'Telepon / WhatsApp','type'=>'text'],
            'kontak_jam'     => ['label'=>'Jam operasional','type'=>'text'],
            'kontak_whatsapp'=> ['label'=>'Nomor WhatsApp admin (contoh: 0812-3456-7890)','type'=>'text'],
            'kontak_wa_pesan' => ['label'=>'Pesan awal saat klik tombol WhatsApp','type'=>'text'],
            'medsos_instagram'=> ['label'=>'Link Instagram IKADIPA','type'=>'text'],
            'medsos_facebook' => ['label'=>'Link Facebook IKADIPA','type'=>'text'],
            'medsos_tiktok'   => ['label'=>'Link TikTok IKADIPA','type'=>'text'],
        ],
    ],
    'struktur' => [
        'label' => 'Struktur Kepengurusan', 'tabel' => 'struktur_organisasi',
        'fields' => [
            'jabatan' => ['label'=>'Jabatan','type'=>'text','required'=>true],
            'nama'    => ['label'=>'Nama','type'=>'text','required'=>true],
            'foto'    => ['label'=>'Foto','type'=>'file'],
            'urutan'  => ['label'=>'Urutan tampil','type'=>'number','default'=>0],
        ],
        'kolom' => ['jabatan','nama','urutan'],
    ],
    'blog' => [
        'label' => 'Blog', 'tabel' => 'blog',
        'fields' => [
            'judul'     => ['label'=>'Judul','type'=>'text','required'=>true],
            'ringkasan' => ['label'=>'Ringkasan','type'=>'textarea','rows'=>3],
            'isi'       => ['label'=>'Isi artikel','type'=>'textarea','rows'=>9,'required'=>true],
            'gambar'    => ['label'=>'Gambar sampul','type'=>'file'],
            'penulis'   => ['label'=>'Penulis','type'=>'text','default'=>'IKADIPA'],
        ],
        'kolom' => ['judul','penulis','created_at'],
    ],
    'agenda' => [
        'label' => 'Agenda', 'tabel' => 'agenda',
        'fields' => [
            'judul'           => ['label'=>'Judul kegiatan','type'=>'text','required'=>true],
            'deskripsi'       => ['label'=>'Deskripsi','type'=>'textarea','rows'=>4],
            'tanggal_mulai'   => ['label'=>'Tanggal & jam mulai','type'=>'datetime-local','required'=>true],
            'tanggal_selesai' => ['label'=>'Tanggal & jam selesai','type'=>'datetime-local'],
            'lokasi'          => ['label'=>'Lokasi','type'=>'text'],
        ],
        'kolom' => ['judul','tanggal_mulai','lokasi'],
    ],
    'pengumuman' => [
        'label' => 'Pengumuman', 'tabel' => 'pengumuman',
        'fields' => [
            'judul' => ['label'=>'Judul pengumuman','type'=>'text','required'=>true],
            'isi'   => ['label'=>'Isi pengumuman','type'=>'textarea','rows'=>8,'required'=>true],
        ],
        'kolom' => ['judul','created_at'],
    ],
    'galeri' => [
        'label' => 'Galeri Foto & Video', 'tabel' => 'galeri',
        'fields' => [
            'judul'      => ['label'=>'Judul','type'=>'text','required'=>true],
            'tipe'       => ['label'=>'Tipe','type'=>'select','opsi'=>['Foto','Video']],
            'file'       => ['label'=>'File gambar/video, atau URL YouTube untuk video','type'=>'file'],
            'keterangan' => ['label'=>'Keterangan','type'=>'textarea','rows'=>3],
        ],
        'kolom' => ['judul','tipe','created_at'],
    ],
    'lowker' => [
        'label' => 'Info Lowker', 'tabel' => 'lowker',
        'fields' => [
            'posisi'      => ['label'=>'Posisi / judul lowongan','type'=>'text','required'=>true],
            'perusahaan'  => ['label'=>'Perusahaan','type'=>'text'],
            'lokasi'      => ['label'=>'Lokasi','type'=>'text'],
            'jenis'       => ['label'=>'Jenis pekerjaan','type'=>'select','opsi'=>['Full-time','Part-time','Magang','Freelance','Lainnya']],
            'gaji'        => ['label'=>'Rentang gaji (opsional)','type'=>'text'],
            'deskripsi'   => ['label'=>'Deskripsi pekerjaan','type'=>'textarea','rows'=>5],
            'persyaratan' => ['label'=>'Persyaratan','type'=>'textarea','rows'=>5],
            'cara_lamar'  => ['label'=>'Cara melamar','type'=>'textarea','rows'=>3],
            'kontak'      => ['label'=>'Kontak lamaran','type'=>'text'],
            'deadline'    => ['label'=>'Batas lamaran','type'=>'date'],
        ],
        'kolom' => ['posisi','perusahaan','lokasi','deadline'],
    ],
];

$tipe = array_key_exists($_GET['tipe'] ?? '', $konfigurasi) ? $_GET['tipe'] : 'sambutan';
$cfg  = $konfigurasi[$tipe];
$id   = (int)($_GET['id'] ?? 0);
$pesan = '';
$error = false;

/* ---- Simpan ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['hapus'])) {
    require_csrf();
    try {
        if ($cfg['satuan']) {
            foreach ($cfg['kunci'] as $kunci => $def) {
                $nilai = $_POST[$kunci] ?? '';
                if ($def['type'] === 'file' && !empty($_FILES[$kunci]['name'])) {
                    $unggah = upload_gambar($kunci, 'konten');
                    if ($unggah) {
                        $lama = $_POST['lama_'.$kunci] ?? '';
                        if ($lama) hapus_gambar($lama);
                        $nilai = $unggah;
                    }
                } elseif ($def['type'] === 'file') {
                    $nilai = $_POST['lama_'.$kunci] ?? '';
                }
                $st = $pdo->prepare("INSERT INTO konten (kunci,judul,isi) VALUES (?,?,?) ON DUPLICATE KEY UPDATE isi=VALUES(isi), judul=VALUES(judul)");
                $st->execute([$kunci, $def['label'], trim($nilai)]);
            }
            $pesan = 'Konten berhasil disimpan.';
        } else {
            $data = [];
            foreach ($cfg['fields'] as $field => $def) {
                $nilai = $_POST[$field] ?? '';
                if ($def['type'] === 'file') {
                    $nilai = $_POST['lama_'.$field] ?? '';
                    if (!empty($_FILES[$field]['name'])) {
                        $unggah = upload_media($field, strtolower($tipe));
                        if ($unggah) { if ($nilai) hapus_gambar($nilai); $nilai = $unggah; }
                    }
                    if (!empty($_POST['hapus_'.$field])) { hapus_gambar($nilai); $nilai = ''; }
                } elseif ($def['type'] === 'datetime-local') {
                    if ($nilai !== '') {
                        $nilai = str_replace('T', ' ', $nilai);
                        if (strlen($nilai) === 16) $nilai .= ':00';
                    } else { $nilai = null; }
                } elseif ($def['type'] === 'date') {
                    $nilai = $nilai === '' ? null : $nilai;
                } elseif ($def['type'] === 'number') {
                    $nilai = (int)$nilai;
                } else {
                    $nilai = trim($nilai);
                    if ($nilai === '' && isset($def['default'])) $nilai = $def['default'];
                }
                $data[$field] = $nilai;
            }
            if ($id) {
                $set = implode(',', array_map(fn($f) => "$f=?", array_keys($data)));
                $st = $pdo->prepare("UPDATE {$cfg['tabel']} SET $set WHERE id=?");
                $st->execute([...array_values($data), $id]);
                $pesan = 'Data berhasil diperbarui.';
            } else {
                $kolom = implode(',', array_keys($data));
                $tanda = implode(',', array_fill(0, count($data), '?'));
                $st = $pdo->prepare("INSERT INTO {$cfg['tabel']} ($kolom) VALUES ($tanda)");
                $st->execute(array_values($data));
                $pesan = 'Data berhasil ditambahkan.';
            }
        }
    } catch (PDOException $ex) {
        $error = true;
        $pesan = 'Gagal menyimpan data: ' . $ex->getMessage();
    }
}

/* ---- Hapus ---- */
if (isset($_POST['hapus']) && !$cfg['satuan']) {
    require_csrf();
    $hapus = (int)$_POST['hapus'];
    try {
        $st = $pdo->prepare("SELECT * FROM {$cfg['tabel']} WHERE id=?");$st->execute([$hapus]);$lama = $st->fetch();
        $pdo->prepare("DELETE FROM {$cfg['tabel']} WHERE id=?")->execute([$hapus]);
        if ($lama) foreach ($cfg['fields'] as $f => $def) if ($def['type'] === 'file') hapus_gambar($lama[$f]);
        $pesan = 'Data berhasil dihapus.';
    } catch (PDOException $ex) { $error=true;$pesan='Gagal menghapus data.'; }
}

/* ---- Ambil data ---- */
$baris = [];
$nilaiSatuan = [];
try {
    if ($cfg['satuan']) {
        foreach (array_keys($cfg['kunci']) as $kunci) $nilaiSatuan[$kunci] = konten($kunci, '');
    } else {
        $baris = $pdo->query("SELECT * FROM {$cfg['tabel']} ORDER BY id DESC")->fetchAll();
    }
} catch (PDOException $ex) {}

$sedangEdit = null;
if ($id && !$cfg['satuan']) {
    foreach ($baris as $b) if ((int)$b['id'] === $id) { $sedangEdit = $b; break; }
}

$page_title='Konten Website';$base='../';$active='konten';
require __DIR__.'/../includes/header.php';
?>
<div class="admin-shell">
<?php require __DIR__.'/../includes/admin_sidebar.php'; ?>
<main class="admin-main">
  <div class="admin-top"><div><h1>Konten website</h1><p>Kelola seluruh informasi yang tampil di menu beranda.</p></div><a class="btn btn-small" href="../index.php" target="_blank">Lihat website ↗</a></div>
  <div class="admin-content">
    <?php if($pesan): ?><div class="alert <?=$error?'error':''?>"><?=e($pesan)?></div><?php endif; ?>
    <div class="tabs" style="margin-bottom:20px">
      <?php foreach($konfigurasi as $k=>$c): ?>
        <a class="tab <?=$tipe===$k?'aktif':''?>" href="konten.php?tipe=<?=$k?>"><?=e($c['label'])?></a>
      <?php endforeach; ?>
    </div>

    <?php if($cfg['satuan']): ?>
      <div class="panel" style="max-width:820px">
        <div class="panel-head"><h2><?=e($cfg['label'])?></h2></div>
        <p class="muted" style="margin-top:-6px"><?=e($cfg['petunjuk'])?></p>
        <form method="post" enctype="multipart/form-data">
          <?php csrf_field(); ?>
          <?php foreach($cfg['kunci'] as $kunci=>$def): ?>
            <div class="form-group" style="margin-bottom:16px">
              <label><?=e($def['label'])?></label>
              <?php if($def['type']==='textarea'): ?>
                <textarea class="field" name="<?=e($kunci)?>" rows="<?=e($def['rows']??4)?>" <?=!empty($def['required'])?'required':''?>><?=e($nilaiSatuan[$kunci]??'')?></textarea>
              <?php elseif($def['type']==='file'): ?>
                <?php if(!empty($nilaiSatuan[$kunci])): ?><p class="muted" style="font-size:12px">File saat ini: <?=e($nilaiSatuan[$kunci])?></p><?php endif; ?>
                <input class="field" type="file" name="<?=e($kunci)?>" accept="image/*">
                <input type="hidden" name="lama_<?=e($kunci)?>" value="<?=e($nilaiSatuan[$kunci]??'')?>">
              <?php else: ?>
                <input class="field" type="<?=e($def['type'])?>" name="<?=e($kunci)?>" value="<?=e($nilaiSatuan[$kunci]??'')?>" <?=!empty($def['required'])?'required':''?>>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
          <button class="btn">Simpan konten</button>
        </form>
      </div>
    <?php elseif($sedangEdit !== null || (!$id && isset($_GET['form']))): ?>
      <div class="panel" style="max-width:820px">
        <div class="panel-head"><h2><?=$sedangEdit?'Edit':'Tambah'?> <?=e($cfg['label'])?></h2><a class="text-link" href="konten.php?tipe=<?=$tipe?>">← Kembali ke daftar</a></div>
        <form method="post" enctype="multipart/form-data">
          <?php csrf_field(); ?>
          <?php if($sedangEdit): ?><input type="hidden" name="id" value="<?=$id?>"><?php endif; ?>
          <?php foreach($cfg['fields'] as $field=>$def): $val=$sedangEdit[$field]??($def['default']??''); ?>
            <div class="form-group" style="margin-bottom:16px">
              <label><?=e($def['label'])?></label>
              <?php if($def['type']==='textarea'): ?>
                <textarea class="field" name="<?=e($field)?>" rows="<?=e($def['rows']??4)?>" <?=!empty($def['required'])?'required':''?>><?=e($val)?></textarea>
              <?php elseif($def['type']==='select'): ?>
                <select class="field" name="<?=e($field)?>"><?php foreach($def['opsi'] as $o): ?><option <?=$val===$o?'selected':''?>><?=e($o)?></option><?php endforeach; ?></select>
              <?php elseif($def['type']==='file'): ?>
                <?php if($val): ?><p class="muted" style="font-size:12px">File saat ini: <?=e($val)?> <label style="display:inline-flex;gap:5px;align-items:center;font-weight:500"><input type="checkbox" name="hapus_<?=e($field)?>" value="1"> hapus file</label></p><?php endif; ?>
                <input class="field" type="file" name="<?=e($field)?>" accept="image/*,video/*">
                <input type="hidden" name="lama_<?=e($field)?>" value="<?=e($val)?>">
              <?php elseif($def['type']==='datetime-local'): ?>
                <input class="field" type="datetime-local" name="<?=e($field)?>" value="<?=e($val?str_replace(' ','T',substr($val,0,16)):'')?>" <?=!empty($def['required'])?'required':''?>>
              <?php else: ?>
                <input class="field" type="<?=e($def['type'])?>" name="<?=e($field)?>" value="<?=e($val)?>" <?=!empty($def['required'])?'required':''?>>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
          <button class="btn">Simpan data</button>
        </form>
      </div>
    <?php else: ?>
      <div class="panel">
        <div class="panel-head"><h2>Daftar <?=e($cfg['label'])?></h2><a class="btn btn-small" href="konten.php?tipe=<?=$tipe?>&form=1">+ Tambah data</a></div>
        <div class="table-wrap"><table class="data-table">
          <thead><tr><?php foreach($cfg['kolom'] as $k): ?><th><?=e(ucfirst(str_replace('_',' ',$k)))?></th><?php endforeach; ?><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach($baris as $b): ?>
              <tr>
                <?php foreach($cfg['kolom'] as $k): $v=$b[$k]??''; ?>
                  <td><?=e($k==='created_at'?tanggal_id($v):($v!==''?ringkas($v,80):'-'))?></td>
                <?php endforeach; ?>
                <td><div class="actions"><a class="text-link" href="konten.php?tipe=<?=$tipe?>&id=<?=$b['id']?>">Edit</a><form method="post" style="display:inline"><?php csrf_field(); ?><input type="hidden" name="hapus" value="<?=$b['id']?>"><button type="submit" class="text-link" data-confirm="Yakin ingin menghapus data ini?">Hapus</button></form></div></td>
              </tr>
            <?php endforeach; ?>
            <?php if(!$baris): ?><tr><td colspan="<?=count($cfg['kolom'])+1?>" class="empty">Belum ada data. Klik “Tambah data” untuk membuat konten baru.</td></tr><?php endif; ?>
          </tbody>
        </table></div>
      </div>
    <?php endif; ?>
  </div>
</main>
</div>
<?php require __DIR__.'/../includes/footer.php'; ?>
