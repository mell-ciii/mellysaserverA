<?php
/**
 * modules/poliklinik/tambah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form tambah poliklinik. Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Tambah Poliklinik';
$halaman_aktif = 'poliklinik';
$crumb         = 'Data Master &middot; <a href="index.php">Poliklinik</a> &middot; Tambah';

$error = '';
$form  = ['nama_poli' => '', 'lokasi' => '', 'keterangan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'nama_poli'  => trim($_POST['nama_poli'] ?? ''),
        'lokasi'     => trim($_POST['lokasi'] ?? ''),
        'keterangan' => trim($_POST['keterangan'] ?? ''),
    ];

    $hasil = apiPost('/poliklinik/tambah.php', $form, tokenSaat());
    tanganiUnauthorized($hasil);

    if (!empty($hasil['status'])) {
        setFlash('sukses', $hasil['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasil['message'] ?? 'Gagal menambah poliklinik.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Tambah Poliklinik</h2>
        <p>Lengkapi data poliklinik baru di bawah ini.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline"><?= ikon('kembali', 18) ?> Kembali</a>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($error) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas" style="max-width:760px;">
    <div class="kepala"><h3>Form Poliklinik</h3></div>
    <div class="badan">
        <form method="post" action="">
            <div class="form-grid">
                <div class="field penuh">
                    <label>Nama Poliklinik <span class="wajib">*</span></label>
                    <input type="text" name="nama_poli" value="<?= e($form['nama_poli']) ?>" placeholder="contoh: Poli Umum" required>
                </div>
                <div class="field penuh">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" value="<?= e($form['lokasi']) ?>" placeholder="contoh: Lantai 1, Gedung A">
                </div>
                <div class="field penuh">
                    <label>Keterangan</label>
                    <textarea name="keterangan" placeholder="Deskripsi singkat poliklinik"><?= e($form['keterangan']) ?></textarea>
                </div>
            </div>
            <div style="margin-top:22px;display:flex;gap:12px;">
                <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cek', 18) ?> Simpan</button>
                <a href="index.php" class="btn-rs btn-rs-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
