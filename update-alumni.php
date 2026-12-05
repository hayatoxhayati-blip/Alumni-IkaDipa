<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Update Data Alumni';
$base = '';
$active = 'update';

$error = '';
$data = null;
$nim = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $aksi = $_POST['aksi'] ?? 'cari';

    if ($aksi === 'cari') {
        $nim = trim($_POST['nim'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if ($nim === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Isi NIM dan email yang valid untuk mencari data Anda.';
        } else {
            try {
                $st = $pdo->prepare("SELECT * FROM alumni WHERE nim=? AND email=? LIMIT 1");
                $st->execute([$nim, $email]);
                $data = $st->fetch();
                if (!$data) $error = 'Data alumni dengan NIM dan email tersebut tidak ditemukan. Hubungi admin jika email Anda belum terdaftar.';
            } catch (PDOException $e) {
                $error = 'Pencarian data gagal. Silakan coba lagi nanti.';
            }
        }
    } elseif ($aksi === 'simpan') {
        $nim = trim($_POST['nim'] ?? '');
        $email = trim($_POST['email'] ?? '');
        try {
            $st = $pdo->prepare("SELECT * FROM alumni WHERE nim=? AND email=? LIMIT 1");
            $st->execute([$nim, $email]);
            $data = $st->fetch();
        } catch (PDOException $e) {
            $data = null;
        }

        if (!$data) {
            $error = 'Data tidak ditemukan. Mulai lagi dari pencarian data.';
        } else {
            $nama = trim($_POST['nama'] ?? '');
            $emailBaru = trim($_POST['email_baru'] ?? '');
            $tahunMasuk = post_value('tahun_masuk');
            $tahunLulus = post_value('tahun_lulus');
            $jurusanId = post_value('jurusan_id');

            if ($nama === '') {
                $error = 'Nama lengkap wajib diisi.';
            } elseif ($emailBaru === '' || !filter_var($emailBaru, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email baru harus valid.';
            } elseif (($tahunMasuk && !ctype_digit((string)$tahunMasuk)) || ($tahunLulus && !ctype_digit((string)$tahunLulus))) {
                $error = 'Tahun masuk/lulus harus berupa angka.';
            } else {
                [$fotoBaru, $fotoError] = handle_photo_upload('foto', $data['foto']);
                if ($fotoError) {
                    $error = $fotoError;
                } else {
                    try {
                        $st = $pdo->prepare("UPDATE alumni SET nama=?, jenis_kelamin=?, email=?, telepon=?, alamat=?, jurusan_id=?, tahun_masuk=?, tahun_lulus=?, pekerjaan=?, perusahaan=?, foto=? WHERE id=?");
                        $st->execute([
                            $nama,
                            post_value('jenis_kelamin'),
                            $emailBaru,
                            post_value('telepon'),
                            post_value('alamat'),
                            $jurusanId !== null && $jurusanId !== '' ? (int)$jurusanId : null,
                            $tahunMasuk ?: null,
                            $tahunLulus ?: null,
                            post_value('pekerjaan'),
                            post_value('perusahaan'),
                            $fotoBaru,
                            $data['id'],
                        ]);
                        if ($fotoBaru && $fotoBaru !== $data['foto']) delete_photo($data['foto']);
                        flash('Data alumni berhasil diperbarui.');
                        header('Location: ' . app_url('update-alumni.php?sukses=1'));
                        exit;
                    } catch (PDOException $e) {
                        $error = 'Gagal menyimpan perubahan. Silakan coba lagi nanti.';
                    }
                }
            }
        }
    }
}

$sukses = isset($_GET['sukses']);
$jurusans = $pdo->query("SELECT * FROM jurusan ORDER BY nama_jurusan")->fetchAll();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/site_header.php';
?>
<main class="container">
  <div class="page-title">
    <div class="eyebrow">PERBARUI PROFIL</div>
    <h1>Update data alumni.</h1>
    <p class="muted">Perbarui data Anda sendiri. Verifikasi dilakukan dengan NIM dan email yang terdaftar.</p>
  </div>
  <div class="form-wrap panel">
    <?php if ($sukses): ?><div class="alert">Data alumni berhasil diperbarui.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <?php show_flash(); ?>

    <?php if (!$data): ?>
      <h2 style="color:var(--navy);font-size:19px;margin:0 0 6px">Cari data Anda</h2>
      <p class="muted" style="margin-top:0">Masukkan NIM dan email yang digunakan saat mendaftar.</p>
      <form method="post">
        <?php csrf_field(); ?>
        <input type="hidden" name="aksi" value="cari">
        <div class="form-grid">
          <div class="form-group"><label>NIM / NIS *</label><input class="field" name="nim" value="<?= e($nim) ?>" required></div>
          <div class="form-group"><label>Email terdaftar *</label><input class="field" type="email" name="email" value="<?= e($email) ?>" required></div>
        </div>
        <div class="form-group full" style="margin-top:18px"><button class="btn" type="submit">Cari data saya ↗</button></div>
      </form>
    <?php else: ?>
      <h2 style="color:var(--navy);font-size:19px;margin:0 0 6px">Edit data alumni</h2>
      <p class="muted" style="margin-top:0">NIM: <strong><?= e($data['nim']) ?></strong>. NIM tidak dapat diubah; hubungi admin jika ada kesalahan.</p>
      <form method="post" enctype="multipart/form-data">
        <?php csrf_field(); ?>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="nim" value="<?= e($data['nim']) ?>">
        <input type="hidden" name="email" value="<?= e($data['email']) ?>">
        <div class="form-grid">
          <div class="form-group full"><label>Nama lengkap *</label><input class="field" name="nama" value="<?= e($data['nama']) ?>" required></div>
          <div class="form-group"><label>Jenis kelamin</label><select class="field" name="jenis_kelamin"><option value="">Pilih</option><option value="Laki-laki" <?= $data['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option><option value="Perempuan" <?= $data['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option></select></div>
          <div class="form-group"><label>Email *</label><input class="field" type="email" name="email_baru" value="<?= e($data['email']) ?>" required></div>
          <div class="form-group"><label>Nomor telepon</label><input class="field" name="telepon" value="<?= e($data['telepon'] ?? '') ?>"></div>
          <div class="form-group"><label>Program studi</label><select class="field" name="jurusan_id"><option value="">Pilih jurusan</option><?php foreach ($jurusans as $j): ?><option value="<?= $j['id'] ?>" <?= (int)($data['jurusan_id'] ?? 0) === (int)$j['id'] ? 'selected' : '' ?>><?= e($j['nama_jurusan']) ?></option><?php endforeach; ?></select></div>
          <div class="form-group"><label>Tahun masuk</label><input class="field" type="number" name="tahun_masuk" min="1950" max="<?= date('Y') ?>" value="<?= e($data['tahun_masuk'] ?? '') ?>"></div>
          <div class="form-group"><label>Tahun lulus</label><input class="field" type="number" name="tahun_lulus" min="1950" max="<?= date('Y') + 5 ?>" value="<?= e($data['tahun_lulus'] ?? '') ?>"></div>
          <div class="form-group"><label>Pekerjaan</label><input class="field" name="pekerjaan" value="<?= e($data['pekerjaan'] ?? '') ?>"></div>
          <div class="form-group"><label>Perusahaan / instansi</label><input class="field" name="perusahaan" value="<?= e($data['perusahaan'] ?? '') ?>"></div>
          <div class="form-group full"><label>Alamat</label><textarea class="field" name="alamat" rows="3"><?= e($data['alamat'] ?? '') ?></textarea></div>
          <div class="form-group full">
            <label>Foto profil (JPG/PNG/WEBP, maks 2 MB)</label>
            <?php if ($data['foto']): ?><p class="muted" style="font-size:12px"><img loading="lazy" src="assets/uploads/<?= e($data['foto']) ?>" alt="Foto <?= e($data['nama']) ?>" style="width:64px;height:64px;object-fit:cover;border-radius:12px;vertical-align:middle;margin-right:8px">Foto saat ini: <?= e($data['foto']) ?></p><?php endif; ?>
            <input class="field" type="file" name="foto" accept="image/jpeg,image/png,image/webp">
          </div>
        </div>
        <div class="form-group full" style="margin-top:18px">
          <button class="btn" type="submit">Simpan perubahan ↗</button>
          <a class="btn btn-light" href="<?= app_url('update-alumni.php') ?>">Batal</a>
        </div>
      </form>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
