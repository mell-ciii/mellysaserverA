<?php
/**
 * modules/laporan/riwayat_pasien.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Laporan riwayat kunjungan seorang pasien.
 * Admin & dokter memilih pasien; pasien otomatis melihat datanya sendiri.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'dokter', 'pasien');

$halaman       = 'Riwayat Pasien';
$halaman_aktif = 'laporan';
$crumb         = 'Layanan &middot; <a href="index.php">Laporan</a> &middot; Riwayat Pasien';

$role         = roleSaat();
$daftarPasien = [];  // untuk <select> (admin/dokter)
$idPasien     = 0;
$belumTertaut = false;

if (bolehRole('admin', 'dokter')) {
    // Ambil daftar pasien untuk pilihan
    $hasilPasien = apiGet('/pasien/index.php', tokenSaat());
    tanganiUnauthorized($hasilPasien);
    $daftarPasien = (!empty($hasilPasien['status']) && is_array($hasilPasien['data'])) ? $hasilPasien['data'] : [];

    $idPasien = (int) ($_GET['id_pasien'] ?? 0);
} else {
    // Pasien: otomatis memakai data miliknya sendiri
    $idPasien     = idPasienSaat();
    $belumTertaut = ($idPasien <= 0);
}

$data           = [];
$kunjungan      = [];
$totalKunjungan = 0;
$pesan          = '';

if ($idPasien > 0) {
    $path  = '/laporan/riwayat_pasien.php?id_pasien=' . urlencode($idPasien);
    $hasil = apiGet($path, tokenSaat());
    tanganiUnauthorized($hasil);

    $data  = (!empty($hasil['status']) && is_array($hasil['data'])) ? $hasil['data'] : [];
    $pesan = empty($hasil['status']) ? ($hasil['message'] ?? 'Gagal memuat data.') : '';

    // Data dapat berupa daftar kunjungan langsung, atau dibungkus dalam kunci 'kunjungan'
    $kunjungan = $data;
    if (isset($data['kunjungan']) && is_array($data['kunjungan'])) {
        $kunjungan = $data['kunjungan'];
    }

    // Ringkasan total kunjungan (pakai nilai dari server bila ada, jika tidak hitung dari baris)
    $totalKunjungan = isset($data['total_kunjungan'])
        ? (int) $data['total_kunjungan']
        : count($kunjungan);
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Laporan Riwayat Pasien</h2>
        <p>Riwayat kunjungan pasien beserta keluhan, diagnosis, dan tindakan.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline no-print"><?= ikon('kembali', 18) ?> Kembali</a>
        <button type="button" class="btn-rs btn-rs-emas no-print" onclick="window.print()"><?= ikon('cetak', 18) ?> Cetak</button>
    </div>
</div>

<div class="cetak-judul">
    <h2><?= e(APP_NAME) ?></h2>
    <h3>Laporan Riwayat Pasien</h3>
    <p>Dicetak: <?= date('d M Y') ?></p>
</div>

<?php if ($belumTertaut): ?>
    <div class="alert-rs info no-print">
        <span class="ic"><?= ikon('info', 20) ?></span>
        <span>Akun belum tertaut ke data pasien.</span>
    </div>
<?php endif; ?>

<?php if (bolehRole('admin', 'dokter')): ?>
    <div class="rs-card garis-emas no-print" style="margin-bottom:18px;">
        <div class="badan">
            <form method="get" action="">
                <div class="form-grid">
                    <div class="field penuh">
                        <label>Pilih Pasien</label>
                        <select name="id_pasien">
                            <option value="">-- Pilih Pasien --</option>
                            <?php foreach ($daftarPasien as $p): ?>
                                <option value="<?= (int) ($p['id_pasien'] ?? 0) ?>" <?= ((int) ($p['id_pasien'] ?? 0) === $idPasien) ? 'selected' : '' ?>>
                                    <?= e(($p['no_rm'] ?? '-') . ' - ' . ($p['nama_pasien'] ?? '-')) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div style="margin-top:18px;">
                    <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cari', 18) ?> Tampilkan</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php if ($pesan !== ''): ?>
    <div class="alert-rs gagal no-print"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($pesan) ?></span></div>
<?php endif; ?>

<?php if ($idPasien > 0): ?>
    <div class="grid-stat">
        <div class="stat emas">
            <div class="ikon"><?= ikon('kunjungan', 24) ?></div>
            <div>
                <div class="angka"><?= $totalKunjungan ?></div>
                <div class="label">Total Kunjungan</div>
            </div>
        </div>
    </div>

    <div class="rs-card garis-emas">
        <div class="kepala">
            <div>
                <h3>Riwayat Kunjungan</h3>
                <div class="sub">Total <?= count($kunjungan) ?> kunjungan tercatat</div>
            </div>
        </div>
        <div class="badan">
            <?php if (empty($kunjungan)): ?>
                <div class="kosong">
                    <div class="ikon-bulat"><?= ikon('laporan', 30) ?></div>
                    Belum ada riwayat kunjungan untuk pasien ini.
                </div>
            <?php else: ?>
                <div class="tabel-bungkus">
                    <table class="rs-table">
                        <thead>
                            <tr>
                                <th style="width:56px;">No</th>
                                <th>Tanggal</th>
                                <th>Dokter</th>
                                <th>Poliklinik</th>
                                <th>Keluhan</th>
                                <th>Diagnosis</th>
                                <th>Tindakan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kunjungan as $i => $row): ?>
                                <tr>
                                    <td style="color:var(--ink-500);"><?= $i + 1 ?></td>
                                    <td><?= e(tanggalID($row['tanggal_kunjungan'] ?? '')) ?></td>
                                    <td><?= e($row['nama_dokter'] ?? '-') ?></td>
                                    <td><?= e($row['nama_poli'] ?? '-') ?></td>
                                    <td><?= e($row['keluhan'] ?? '-') ?></td>
                                    <td><?= e($row['diagnosis'] ?? '-') ?></td>
                                    <td><?= e($row['tindakan'] ?? '-') ?></td>
                                    <td><span class="badge-rs <?= e(warnaStatus($row['status'] ?? '')) ?>"><?= e($row['status'] ?? '-') ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php elseif (!$belumTertaut): ?>
    <div class="rs-card garis-emas no-print">
        <div class="badan">
            <div class="kosong">
                <div class="ikon-bulat"><?= ikon('pasien', 30) ?></div>
                Silakan pilih pasien terlebih dahulu untuk menampilkan riwayat kunjungan.
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
