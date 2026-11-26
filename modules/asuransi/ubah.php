<?php
/**
 * modules/asuransi/ubah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form ubah asuransi. Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Ubah Asuransi';
$halaman_aktif = 'asuransi';
$crumb         = 'Data Master &middot; <a href="index.php">Asuransi</a> &middot; Ubah';

$id    = (int) ($_GET['id'] ?? 0);
$error = '';

// Ambil data lama
$hasil = apiGet('/asuransi/detail.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

if (empty($hasil['status'])) {
    setFlash('gagal', $hasil['message'] ?? 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$form = $hasil['data'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'nama_asuransi' => trim($_POST['nama_asuransi'] ?? ''),
        'jenis'         => trim($_POST['jenis'] ?? ''),
        'no_kontak'     => trim($_POST['no_kontak'] ?? ''),
        'keterangan'    => trim($_POST['keterangan'] ?? ''),
    ];

    $hasilUbah = apiPut('/asuransi/ubah.php?id=' . $id, $form, tokenSaat());
    tanganiUnauthorized($hasilUbah);

    if (!empty($hasilUbah['status'])) {
        setFlash('sukses', $hasilUbah['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasilUbah['message'] ?? 'Gagal mengubah asuransi.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Ubah Asuransi</h2>
        <p>Perbarui informasi asuransi.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline"><?= ikon('kembali', 18) ?> Kembali</a>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($error) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas" style="max-width:760px;">
    <div class="kepala"><h3>Form Asuransi</h3></div>
    <div class="badan">
        <form method="post" action="">
            <div class="form-grid">
                <div class="field penuh">
                    <label>Nama Asuransi <span class="wajib">*</span></label>
                    <input type="text" name="nama_asuransi" value="<?= e($form['nama_asuransi'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label>Jenis</label>
                    <input type="text" name="jenis" value="<?= e($form['jenis'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>No Kontak</label>
                    <input type="text" name="no_kontak" value="<?= e($form['no_kontak'] ?? '') ?>">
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
