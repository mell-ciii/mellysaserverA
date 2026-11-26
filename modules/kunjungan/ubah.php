<?php
/**
 * modules/kunjungan/ubah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form ubah kunjungan. Hanya admin dan dokter.
 *   - admin  : boleh ubah seluruh data kunjungan
 *   - dokter : hanya diagnosis, tindakan, dan status (miliknya)
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'dokter');

$halaman       = 'Ubah Kunjungan';
$halaman_aktif = 'kunjungan';
$crumb         = 'Layanan &middot; <a href="index.php">Kunjungan</a> &middot; Ubah';

$id    = (int) ($_GET['id'] ?? 0);
$error = '';

// --- Ambil data lama ---
$hasil = apiGet('/kunjungan/detail.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

if (empty($hasil['status'])) {
    setFlash('gagal', $hasil['message'] ?? 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$form = $hasil['data'];

// --- Khusus admin: daftar dokter & poliklinik untuk select ---
$dokter = [];
$poli   = [];
if (bolehRole('admin')) {
    $hasilDokter = apiGet('/dokter/index.php', tokenSaat());
    tanganiUnauthorized($hasilDokter);
    $dokter = (!empty($hasilDokter['status']) && is_array($hasilDokter['data'])) ? $hasilDokter['data'] : [];

    $hasilPoli = apiGet('/poliklinik/index.php', tokenSaat());
    tanganiUnauthorized($hasilPoli);
    $poli = (!empty($hasilPoli['status']) && is_array($hasilPoli['data'])) ? $hasilPoli['data'] : [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (bolehRole('admin')) {
        // Admin: kirim seluruh field
        $form = [
            'id_dokter'         => (int) ($_POST['id_dokter'] ?? 0),
            'id_poli'           => (int) ($_POST['id_poli'] ?? 0),
            'tanggal_kunjungan' => trim($_POST['tanggal_kunjungan'] ?? ''),
            'keluhan'           => trim($_POST['keluhan'] ?? ''),
            'diagnosis'         => trim($_POST['diagnosis'] ?? ''),
            'tindakan'          => trim($_POST['tindakan'] ?? ''),
            'status'            => trim($_POST['status'] ?? ''),
        ];
    } else {
        // Dokter: hanya tiga field
        $form = [
            'diagnosis' => trim($_POST['diagnosis'] ?? ''),
            'tindakan'  => trim($_POST['tindakan'] ?? ''),
            'status'    => trim($_POST['status'] ?? ''),
        ];
    }

    $hasilUbah = apiPut('/kunjungan/ubah.php?id=' . $id, $form, tokenSaat());
    tanganiUnauthorized($hasilUbah);

    if (!empty($hasilUbah['status'])) {
        setFlash('sukses', $hasilUbah['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasilUbah['message'] ?? 'Gagal mengubah kunjungan.';
}

// Data tampilan untuk dokter (nilai asli kunjungan)
$info = $hasil['data'];

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2><?= bolehRole('admin') ? 'Ubah Kunjungan' : 'Periksa Kunjungan' ?></h2>
        <p><?= bolehRole('admin') ? 'Perbarui data kunjungan.' : 'Isi hasil pemeriksaan pasien.' ?></p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline"><?= ikon('kembali', 18) ?> Kembali</a>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($error) ?></span></div>
<?php endif; ?>

<?php if (bolehRole('admin')): ?>
    <!-- Form penuh untuk admin -->
    <div class="rs-card garis-emas" style="max-width:760px;">
        <div class="kepala"><h3>Form Kunjungan</h3></div>
        <div class="badan">
            <form method="post" action="">
                <div class="form-grid">
                    <div class="field penuh">
                        <label>Pasien</label>
                        <input type="text" value="<?= e($info['nama_pasien'] ?? '-') ?><?= !empty($info['no_rm']) ? ' (' . e($info['no_rm']) . ')' : '' ?>" readonly>
                    </div>
                    <div class="field">
                        <label>Poliklinik <span class="wajib">*</span></label>
                        <select name="id_poli" required>
                            <option value="">-- Pilih Poliklinik --</option>
                            <?php foreach ($poli as $pl): ?>
                                <option value="<?= (int) $pl['id_poli'] ?>" <?= (int) ($form['id_poli'] ?? 0) === (int) $pl['id_poli'] ? 'selected' : '' ?>>
                                    <?= e($pl['nama_poli'] ?? '-') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>Dokter <span class="wajib">*</span></label>
                        <select name="id_dokter" required>
                            <option value="">-- Pilih Dokter --</option>
                            <?php foreach ($dokter as $dk): ?>
                                <option value="<?= (int) $dk['id_dokter'] ?>" <?= (int) ($form['id_dokter'] ?? 0) === (int) $dk['id_dokter'] ? 'selected' : '' ?>>
                                    <?= e($dk['nama_dokter'] ?? '-') ?><?= !empty($dk['nama_poli']) ? ' - ' . e($dk['nama_poli']) : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>Tanggal Kunjungan <span class="wajib">*</span></label>
                        <input type="date" name="tanggal_kunjungan" value="<?= e($form['tanggal_kunjungan'] ?? '') ?>" required>
                    </div>
                    <div class="field">
                        <label>Status</label>
                        <select name="status">
                            <option value="menunggu"  <?= ($form['status'] ?? '') === 'menunggu'  ? 'selected' : '' ?>>Menunggu</option>
                            <option value="diperiksa" <?= ($form['status'] ?? '') === 'diperiksa' ? 'selected' : '' ?>>Diperiksa</option>
                            <option value="selesai"   <?= ($form['status'] ?? '') === 'selesai'   ? 'selected' : '' ?>>Selesai</option>
                            <option value="batal"     <?= ($form['status'] ?? '') === 'batal'     ? 'selected' : '' ?>>Batal</option>
                        </select>
                    </div>
                    <div class="field penuh">
                        <label>Keluhan</label>
                        <textarea name="keluhan"><?= e($form['keluhan'] ?? '') ?></textarea>
                    </div>
                    <div class="field penuh">
                        <label>Diagnosis</label>
                        <textarea name="diagnosis"><?= e($form['diagnosis'] ?? '') ?></textarea>
                    </div>
                    <div class="field penuh">
                        <label>Tindakan</label>
                        <textarea name="tindakan"><?= e($form['tindakan'] ?? '') ?></textarea>
                    </div>
                </div>
                <div style="margin-top:22px;display:flex;gap:12px;">
                    <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cek', 18) ?> Simpan Perubahan</button>
                    <a href="index.php" class="btn-rs btn-rs-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
<?php else: ?>
    <!-- Informasi statis + form pemeriksaan untuk dokter -->
    <div class="rs-card" style="max-width:760px;margin-bottom:18px;">
        <div class="kepala"><h3>Informasi Kunjungan</h3></div>
        <div class="badan">
            <div class="form-grid">
                <div class="field">
                    <label>Pasien</label>
                    <div><?= e($info['nama_pasien'] ?? '-') ?><?= !empty($info['no_rm']) ? ' (' . e($info['no_rm']) . ')' : '' ?></div>
                </div>
                <div class="field">
                    <label>Dokter</label>
                    <div><?= e($info['nama_dokter'] ?? '-') ?></div>
                </div>
                <div class="field">
                    <label>Poliklinik</label>
                    <div><?= e($info['nama_poli'] ?? '-') ?></div>
                </div>
                <div class="field">
                    <label>Tanggal Kunjungan</label>
                    <div><?= e(tanggalID($info['tanggal_kunjungan'] ?? '')) ?></div>
                </div>
                <div class="field penuh">
                    <label>Keluhan</label>
                    <div><?= e($info['keluhan'] ?: '-') ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="rs-card garis-emas" style="max-width:760px;">
        <div class="kepala"><h3>Hasil Pemeriksaan</h3></div>
        <div class="badan">
            <form method="post" action="">
                <div class="form-grid">
                    <div class="field penuh">
                        <label>Diagnosis</label>
                        <textarea name="diagnosis"><?= e($form['diagnosis'] ?? '') ?></textarea>
                    </div>
                    <div class="field penuh">
                        <label>Tindakan</label>
                        <textarea name="tindakan"><?= e($form['tindakan'] ?? '') ?></textarea>
                    </div>
                    <div class="field">
                        <label>Status</label>
                        <select name="status">
                            <option value="menunggu"  <?= ($form['status'] ?? '') === 'menunggu'  ? 'selected' : '' ?>>Menunggu</option>
                            <option value="diperiksa" <?= ($form['status'] ?? '') === 'diperiksa' ? 'selected' : '' ?>>Diperiksa</option>
                            <option value="selesai"   <?= ($form['status'] ?? '') === 'selesai'   ? 'selected' : '' ?>>Selesai</option>
                            <option value="batal"     <?= ($form['status'] ?? '') === 'batal'     ? 'selected' : '' ?>>Batal</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top:22px;display:flex;gap:12px;">
                    <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cek', 18) ?> Simpan Pemeriksaan</button>
                    <a href="index.php" class="btn-rs btn-rs-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
