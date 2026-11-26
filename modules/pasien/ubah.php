<?php
/**
 * modules/pasien/ubah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form ubah pasien.
 *  - admin  : boleh mengubah semua field.
 *  - pasien : hanya alamat, no. HP, dan no. kartu asuransi.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'pasien');

$halaman       = 'Ubah Pasien';
$halaman_aktif = 'pasien';
$crumb         = 'Data Master &middot; <a href="index.php">Pasien</a> &middot; Ubah';

$id    = (int) ($_GET['id'] ?? 0);
$admin = bolehRole('admin');
$error = '';

if ($id <= 0) {
    setFlash('gagal', 'ID pasien tidak valid.');
    header('Location: index.php');
    exit;
}

// --- Ambil data lama ---
$hasil = apiGet('/pasien/detail.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

if (empty($hasil['status'])) {
    setFlash('gagal', $hasil['message'] ?? 'Data pasien tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$lama = $hasil['data'];
$form = $lama; // nilai awal form diambil dari data lama

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($admin) {
        // --- Admin: kirim semua field ---
        $kirim = [
            'no_rm'             => trim($_POST['no_rm'] ?? ''),
            'nik'               => trim($_POST['nik'] ?? ''),
            'nama_pasien'       => trim($_POST['nama_pasien'] ?? ''),
            'jenis_kelamin'     => trim($_POST['jenis_kelamin'] ?? ''),
            'tanggal_lahir'     => trim($_POST['tanggal_lahir'] ?? ''),
            'alamat'            => trim($_POST['alamat'] ?? ''),
            'no_hp'             => trim($_POST['no_hp'] ?? ''),
            'id_asuransi'       => trim($_POST['id_asuransi'] ?? ''),
            'no_kartu_asuransi' => trim($_POST['no_kartu_asuransi'] ?? ''),
        ];
    } else {
        // --- Pasien: hanya alamat, no_hp, no_kartu_asuransi ---
        $kirim = [
            'alamat'            => trim($_POST['alamat'] ?? ''),
            'no_hp'             => trim($_POST['no_hp'] ?? ''),
            'no_kartu_asuransi' => trim($_POST['no_kartu_asuransi'] ?? ''),
        ];
    }

    $form = array_merge($lama, $kirim);

    $hasilUbah = apiPut('/pasien/ubah.php?id=' . $id, $kirim, tokenSaat());
    tanganiUnauthorized($hasilUbah);

    if (!empty($hasilUbah['status'])) {
        setFlash('sukses', $hasilUbah['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasilUbah['message'] ?? 'Gagal mengubah pasien.';
}

// --- Daftar asuransi (hanya diperlukan untuk admin) ---
$asuransi = [];
if ($admin) {
    $hasilAsr = apiGet('/asuransi/index.php', tokenSaat());
    tanganiUnauthorized($hasilAsr);
    $asuransi = (!empty($hasilAsr['status']) && is_array($hasilAsr['data'])) ? $hasilAsr['data'] : [];
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Ubah Pasien</h2>
        <p>Perbarui informasi data pasien.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline"><?= ikon('kembali', 18) ?> Kembali</a>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($error) ?></span></div>
<?php endif; ?>

<?php if (!$admin): ?>
    <div class="alert-rs info no-print"><span class="ic"><?= ikon('info', 20) ?></span><span>Anda hanya dapat mengubah Alamat, No. HP, dan No. Kartu Asuransi.</span></div>
<?php endif; ?>

<div class="rs-card garis-emas" style="max-width:860px;">
    <div class="kepala"><h3>Form Pasien</h3></div>
    <div class="badan">
        <form method="post" action="">
            <div class="form-grid">
                <?php if ($admin): ?>
                    <div class="field">
                        <label>No. Rekam Medis <span class="wajib">*</span></label>
                        <input type="text" name="no_rm" value="<?= e($form['no_rm'] ?? '') ?>" required>
                    </div>
                    <div class="field">
                        <label>Nama Pasien <span class="wajib">*</span></label>
                        <input type="text" name="nama_pasien" value="<?= e($form['nama_pasien'] ?? '') ?>" required>
                    </div>
                    <div class="field">
                        <label>Jenis Kelamin <span class="wajib">*</span></label>
                        <select name="jenis_kelamin" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" <?= ($form['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= ($form['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>NIK</label>
                        <input type="text" name="nik" value="<?= e($form['nik'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="<?= e($form['tanggal_lahir'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>No. HP</label>
                        <input type="text" name="no_hp" value="<?= e($form['no_hp'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>Asuransi</label>
                        <select name="id_asuransi">
                            <option value="">Umum / tiada</option>
                            <?php foreach ($asuransi as $a): ?>
                                <option value="<?= (int) $a['id_asuransi'] ?>" <?= (string) ($form['id_asuransi'] ?? '') === (string) $a['id_asuransi'] ? 'selected' : '' ?>>
                                    <?= e($a['nama_asuransi'] ?? '-') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>No. Kartu Asuransi</label>
                        <input type="text" name="no_kartu_asuransi" value="<?= e($form['no_kartu_asuransi'] ?? '') ?>">
                    </div>
                    <div class="field penuh">
                        <label>Alamat</label>
                        <textarea name="alamat"><?= e($form['alamat'] ?? '') ?></textarea>
                    </div>
                <?php else: ?>
                    <div class="field">
                        <label>No. Rekam Medis</label>
                        <div style="font-weight:700;"><?= e($lama['no_rm'] ?? '-') ?></div>
                    </div>
                    <div class="field">
                        <label>Nama Pasien</label>
                        <div style="font-weight:700;"><?= e($lama['nama_pasien'] ?? '-') ?></div>
                    </div>
                    <div class="field">
                        <label>Jenis Kelamin</label>
                        <div><?= e($lama['jenis_kelamin'] ?? '-') ?></div>
                    </div>
                    <div class="field">
                        <label>NIK</label>
                        <div><?= e($lama['nik'] ?? '-') ?></div>
                    </div>
                    <div class="field">
                        <label>Tanggal Lahir</label>
                        <div><?= e(tanggalID($lama['tanggal_lahir'] ?? '')) ?></div>
                    </div>
                    <div class="field">
                        <label>Asuransi</label>
                        <div><?= e(!empty($lama['nama_asuransi']) ? $lama['nama_asuransi'] : 'Umum') ?></div>
                    </div>
                    <div class="field penuh">
                        <label>Alamat</label>
                        <textarea name="alamat"><?= e($form['alamat'] ?? '') ?></textarea>
                    </div>
                    <div class="field">
                        <label>No. HP</label>
                        <input type="text" name="no_hp" value="<?= e($form['no_hp'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>No. Kartu Asuransi</label>
                        <input type="text" name="no_kartu_asuransi" value="<?= e($form['no_kartu_asuransi'] ?? '') ?>">
                    </div>
                <?php endif; ?>
            </div>
            <div style="margin-top:22px;display:flex;gap:12px;">
                <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cek', 18) ?> Simpan Perubahan</button>
                <a href="index.php" class="btn-rs btn-rs-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
