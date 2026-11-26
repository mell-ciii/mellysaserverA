<?php
/**
 * modules/kunjungan/tambah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form pendaftaran kunjungan baru. Hanya admin dan pasien.
 *   - admin  : wajib memilih pasien
 *   - pasien : memakai data pasien yang sedang login (server otomatis)
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'pasien');

$halaman       = 'Tambah Kunjungan';
$halaman_aktif = 'kunjungan';
$crumb         = 'Layanan &middot; <a href="index.php">Kunjungan</a> &middot; Tambah';

$error = '';
$form  = [
    'id_pasien'         => '',
    'id_dokter'         => '',
    'id_poli'           => '',
    'tanggal_kunjungan' => date('Y-m-d'),
    'keluhan'           => '',
];

// --- Ambil daftar dokter & poliklinik ---
$hasilDokter = apiGet('/dokter/index.php', tokenSaat());
tanganiUnauthorized($hasilDokter);
$dokter = (!empty($hasilDokter['status']) && is_array($hasilDokter['data'])) ? $hasilDokter['data'] : [];

$hasilPoli = apiGet('/poliklinik/index.php', tokenSaat());
tanganiUnauthorized($hasilPoli);
$poli = (!empty($hasilPoli['status']) && is_array($hasilPoli['data'])) ? $hasilPoli['data'] : [];

// --- Khusus admin: ambil daftar pasien ---
$pasien = [];
if (bolehRole('admin')) {
    $hasilPasien = apiGet('/pasien/index.php', tokenSaat());
    tanganiUnauthorized($hasilPasien);
    $pasien = (!empty($hasilPasien['status']) && is_array($hasilPasien['data'])) ? $hasilPasien['data'] : [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'id_pasien'         => (int) ($_POST['id_pasien'] ?? 0),
        'id_dokter'         => (int) ($_POST['id_dokter'] ?? 0),
        'id_poli'           => (int) ($_POST['id_poli'] ?? 0),
        'tanggal_kunjungan' => trim($_POST['tanggal_kunjungan'] ?? ''),
        'keluhan'           => trim($_POST['keluhan'] ?? ''),
    ];

    // Kirim body: pasien tidak menyertakan id_pasien (server memakai akun login)
    $body = [
        'id_dokter'         => $form['id_dokter'],
        'id_poli'           => $form['id_poli'],
        'tanggal_kunjungan' => $form['tanggal_kunjungan'],
        'keluhan'           => $form['keluhan'],
    ];
    if (bolehRole('admin')) {
        $body['id_pasien'] = $form['id_pasien'];
    }

    $hasil = apiPost('/kunjungan/tambah.php', $body, tokenSaat());
    tanganiUnauthorized($hasil);

    if (!empty($hasil['status'])) {
        setFlash('sukses', $hasil['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasil['message'] ?? 'Gagal menambah kunjungan.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Tambah Kunjungan</h2>
        <p><?= bolehRole('admin') ? 'Daftarkan kunjungan baru untuk pasien.' : 'Daftarkan kunjungan baru Anda.' ?></p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline"><?= ikon('kembali', 18) ?> Kembali</a>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($error) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas" style="max-width:760px;">
    <div class="kepala"><h3>Form Kunjungan</h3></div>
    <div class="badan">
        <form method="post" action="">
            <div class="form-grid">
                <?php if (bolehRole('admin')): ?>
                    <div class="field penuh">
                        <label>Pasien <span class="wajib">*</span></label>
                        <select name="id_pasien" required>
                            <option value="">-- Pilih Pasien --</option>
                            <?php foreach ($pasien as $ps): ?>
                                <option value="<?= (int) $ps['id_pasien'] ?>" <?= (int) $form['id_pasien'] === (int) $ps['id_pasien'] ? 'selected' : '' ?>>
                                    <?= e($ps['nama_pasien'] ?? '-') ?><?= !empty($ps['no_rm']) ? ' (' . e($ps['no_rm']) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="field">
                    <label>Poliklinik <span class="wajib">*</span></label>
                    <select name="id_poli" required>
                        <option value="">-- Pilih Poliklinik --</option>
                        <?php foreach ($poli as $pl): ?>
                            <option value="<?= (int) $pl['id_poli'] ?>" <?= (int) $form['id_poli'] === (int) $pl['id_poli'] ? 'selected' : '' ?>>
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
                            <option value="<?= (int) $dk['id_dokter'] ?>"
                                    data-poli="<?= (int) ($dk['id_poli'] ?? 0) ?>"
                                    <?= (int) $form['id_dokter'] === (int) $dk['id_dokter'] ? 'selected' : '' ?>>
                                <?= e($dk['nama_dokter'] ?? '-') ?><?= !empty($dk['nama_poli']) ? ' - ' . e($dk['nama_poli']) : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>Tanggal Kunjungan <span class="wajib">*</span></label>
                    <input type="date" name="tanggal_kunjungan" value="<?= e($form['tanggal_kunjungan']) ?>" required>
                </div>

                <div class="field penuh">
                    <label>Keluhan</label>
                    <textarea name="keluhan" placeholder="Tuliskan keluhan pasien"><?= e($form['keluhan']) ?></textarea>
                </div>
            </div>
            <div style="margin-top:22px;display:flex;gap:12px;">
                <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cek', 18) ?> Simpan</button>
                <a href="index.php" class="btn-rs btn-rs-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
// Saat dokter dipilih, poliklinik otomatis mengikuti poli dokter tersebut
document.addEventListener('DOMContentLoaded', function () {
    var selDokter = document.querySelector('select[name="id_dokter"]');
    var selPoli   = document.querySelector('select[name="id_poli"]');
    if (!selDokter || !selPoli) return;
    selDokter.addEventListener('change', function () {
        var opt    = selDokter.options[selDokter.selectedIndex];
        var idPoli = opt ? opt.getAttribute('data-poli') : '';
        if (idPoli && idPoli !== '0') {
            selPoli.value = idPoli;
        }
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
