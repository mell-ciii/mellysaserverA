<?php
/**
 * modules/poliklinik/ubah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form ubah poliklinik. Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Ubah Poliklinik';
$halaman_aktif = 'poliklinik';
$crumb         = 'Data Master &middot; <a href="index.php">Poliklinik</a> &middot; Ubah';

$id    = (int) ($_GET['id'] ?? 0);
$error = '';

// Ambil data lama
$hasil = apiGet('/poliklinik/detail.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

if (empty($hasil['status'])) {
    setFlash('gagal', $hasil['message'] ?? 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$form = $hasil['data'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'nama_poli'  => trim($_POST['nama_poli'] ?? ''),
        'lokasi'     => trim($_POST['lokasi'] ?? ''),
        'keterangan' => trim($_POST['keterangan'] ?? ''),
    ];

    $hasilUbah = apiPut('/poliklinik/ubah.php?id=' . $id, $form, tokenSaat());
    tanganiUnauthorized($hasilUbah);

    if (!empty($hasilUbah['status'])) {
        setFlash('sukses', $hasilUbah['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasilUbah['message'] ?? 'Gagal mengubah poliklinik.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Ubah Poliklinik</h2>
        <p>Perbarui informasi poliklinik.</p>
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
                    <input type="text" name="nama_poli" value="<?= e($form['nama_poli'] ?? '') ?>" required>
                </div>
                <div class="field penuh">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" value="<?= e($form['lokasi'] ?? '') ?>">
                </div>
                <div class="field penuh">
                    <label>Keterangan</label>
                    <textarea name="keterangan"><?= e($form['keterangan'] ?? '') ?></textarea>
                </div>
            </div>
            <div style="margin-top:22px;display:flex;gap:12px;">
                <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cek', 18) ?> Simpan Perubahan</button>
                <a href="index.php" class="btn-rs btn-rs-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
