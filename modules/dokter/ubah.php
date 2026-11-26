<?php
/**
 * modules/dokter/ubah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form ubah dokter. Dapat diakses admin & dokter.
 *  - admin  : boleh mengubah semua field termasuk poliklinik
 *  - dokter : hanya nama, spesialisasi, no STR, no HP (poliklinik
 *             tidak ditampilkan dan tidak dikirim)
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'dokter');

$halaman       = 'Ubah Dokter';
$halaman_aktif = 'dokter';
$crumb         = 'Data Master &middot; <a href="index.php">Dokter</a> &middot; Ubah';

$id    = (int) ($_GET['id'] ?? 0);
$error = '';
$isAdmin = bolehRole('admin');

// Ambil data lama
$hasil = apiGet('/dokter/detail.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

if (empty($hasil['status'])) {
    setFlash('gagal', $hasil['message'] ?? 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$form = $hasil['data'];

// Daftar poliklinik hanya diperlukan oleh admin
$dataPoli = [];
if ($isAdmin) {
    $hasilPoli = apiGet('/poliklinik/index.php', tokenSaat());
    tanganiUnauthorized($hasilPoli);
    $dataPoli  = (!empty($hasilPoli['status']) && is_array($hasilPoli['data'])) ? $hasilPoli['data'] : [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'nama_dokter'  => trim($_POST['nama_dokter'] ?? ''),
        'spesialisasi' => trim($_POST['spesialisasi'] ?? ''),
        'no_str'       => trim($_POST['no_str'] ?? ''),
        'no_hp'        => trim($_POST['no_hp'] ?? ''),
    ];
    // id_poli hanya dikirim oleh admin
    if ($isAdmin) {
        $form['id_poli'] = (int) ($_POST['id_poli'] ?? 0);
    }

    $hasilUbah = apiPut('/dokter/ubah.php?id=' . $id, $form, tokenSaat());
    tanganiUnauthorized($hasilUbah);

    if (!empty($hasilUbah['status'])) {
        setFlash('sukses', $hasilUbah['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasilUbah['message'] ?? 'Gagal mengubah dokter.';
    // Pertahankan id_poli lama untuk tampilan bila gagal
    $form['id_poli'] = $form['id_poli'] ?? ($hasil['data']['id_poli'] ?? '');
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Ubah Dokter</h2>
        <p>Perbarui informasi dokter.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline"><?= ikon('kembali', 18) ?> Kembali</a>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($error) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas" style="max-width:860px;">
    <div class="kepala"><h3>Form Dokter</h3></div>
    <div class="badan">
        <form method="post" action="">
            <div class="form-grid">
                <?php if ($isAdmin): ?>
                    <div class="field penuh">
                        <label>Poliklinik <span class="wajib">*</span></label>
                        <select name="id_poli" required>
                            <option value="">-- Pilih Poliklinik --</option>
                            <?php foreach ($dataPoli as $poli): ?>
                                <option value="<?= (int) $poli['id_poli'] ?>" <?= ((int) ($form['id_poli'] ?? 0) === (int) $poli['id_poli']) ? 'selected' : '' ?>>
                                    <?= e($poli['nama_poli'] ?? '-') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php else: ?>
                    <div class="field penuh">
                        <label>Poliklinik</label>
                        <input type="text" value="<?= e($form['nama_poli'] ?? $hasil['data']['nama_poli'] ?? '-') ?>" disabled>
                        <div class="petunjuk">Poliklinik tidak dapat diubah oleh akun dokter.</div>
                    </div>
                <?php endif; ?>
                <div class="field penuh">
                    <label>Nama Dokter <span class="wajib">*</span></label>
                    <input type="text" name="nama_dokter" value="<?= e($form['nama_dokter'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label>Spesialisasi</label>
                    <input type="text" name="spesialisasi" value="<?= e($form['spesialisasi'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>No STR</label>
                    <input type="text" name="no_str" value="<?= e($form['no_str'] ?? '') ?>">
                </div>
                <div class="field penuh">
                    <label>No HP</label>
                    <input type="text" name="no_hp" value="<?= e($form['no_hp'] ?? '') ?>">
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
