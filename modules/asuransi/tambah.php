<?php
/**
 * modules/asuransi/tambah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form tambah asuransi. Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Tambah Asuransi';
$halaman_aktif = 'asuransi';
$crumb         = 'Data Master &middot; <a href="index.php">Asuransi</a> &middot; Tambah';

$error = '';
$form  = ['nama_asuransi' => '', 'jenis' => '', 'no_kontak' => '', 'keterangan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'nama_asuransi' => trim($_POST['nama_asuransi'] ?? ''),
        'jenis'         => trim($_POST['jenis'] ?? ''),
        'no_kontak'     => trim($_POST['no_kontak'] ?? ''),
        'keterangan'    => trim($_POST['keterangan'] ?? ''),
    ];

    $hasil = apiPost('/asuransi/tambah.php', $form, tokenSaat());
    tanganiUnauthorized($hasil);

    if (!empty($hasil['status'])) {
        setFlash('sukses', $hasil['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasil['message'] ?? 'Gagal menambah asuransi.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Tambah Asuransi</h2>
        <p>Lengkapi data asuransi baru di bawah ini.</p>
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
                    <input type="text" name="nama_asuransi" value="<?= e($form['nama_asuransi']) ?>" placeholder="contoh: BPJS Kesehatan" required>
                </div>
                <div class="field">
                    <label>Jenis</label>
                    <input type="text" name="jenis" value="<?= e($form['jenis']) ?>" placeholder="contoh: Pemerintah / Swasta">
                </div>
                <div class="field">
                    <label>No Kontak</label>
                    <input type="text" name="no_kontak" value="<?= e($form['no_kontak']) ?>" placeholder="contoh: 021-1234567">
                </div>
                <div class="field penuh">
                    <label>Keterangan</label>
                    <textarea name="keterangan" placeholder="Deskripsi singkat asuransi"><?= e($form['keterangan']) ?></textarea>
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
