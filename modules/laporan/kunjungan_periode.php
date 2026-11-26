<?php
/**
 * modules/laporan/kunjungan_periode.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Laporan daftar kunjungan pada rentang tanggal tertentu.
 * Boleh diakses admin & dokter.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'dokter');

$halaman       = 'Kunjungan per Periode';
$halaman_aktif = 'laporan';
$crumb         = 'Layanan &middot; <a href="index.php">Laporan</a> &middot; Kunjungan per Periode';

// --- Filter tanggal (default: awal bulan ini s/d hari ini) ---
$dari   = trim($_GET['dari'] ?? '');
$sampai = trim($_GET['sampai'] ?? '');
if ($dari === '')   $dari   = date('Y-m-01');
if ($sampai === '') $sampai = date('Y-m-d');

$data  = [];
$pesan = '';

// Validasi rentang: tanggal awal tidak boleh melewati tanggal akhir
if ($dari > $sampai) {
    $pesan = 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.';
} else {
    $path  = '/laporan/kunjungan_periode.php?dari=' . urlencode($dari) . '&sampai=' . urlencode($sampai);
    $hasil = apiGet($path, tokenSaat());
    tanganiUnauthorized($hasil);

    $data  = (!empty($hasil['status']) && is_array($hasil['data'])) ? $hasil['data'] : [];
    $pesan = empty($hasil['status']) ? ($hasil['message'] ?? 'Gagal memuat data.') : '';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Laporan Kunjungan per Periode</h2>
        <p>Daftar kunjungan pada rentang tanggal tertentu.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline no-print"><?= ikon('kembali', 18) ?> Kembali</a>
        <button type="button" class="btn-rs btn-rs-emas no-print" onclick="window.print()"><?= ikon('cetak', 18) ?> Cetak</button>
    </div>
</div>

<div class="cetak-judul">
    <h2><?= e(APP_NAME) ?></h2>
    <h3>Laporan Kunjungan per Periode</h3>
    <p>Periode: <?= e(tanggalID($dari)) ?> s/d <?= e(tanggalID($sampai)) ?></p>
    <p>Dicetak: <?= date('d M Y') ?></p>
</div>

<div class="rs-card garis-emas no-print" style="margin-bottom:18px;">
    <div class="badan">
        <form method="get" action="">
            <div class="form-grid">
                <div class="field">
                    <label>Dari Tanggal</label>
                    <input type="date" name="dari" value="<?= e($dari) ?>">
                </div>
                <div class="field">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="sampai" value="<?= e($sampai) ?>">
                </div>
            </div>
            <div style="margin-top:18px;">
                <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cari', 18) ?> Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert-rs gagal no-print"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($pesan) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas">
    <div class="kepala">
        <div>
            <h3>Daftar Kunjungan</h3>
            <div class="sub">Periode <?= e(tanggalID($dari)) ?> s/d <?= e(tanggalID($sampai)) ?> &middot; Total <?= count($data) ?> kunjungan</div>
        </div>
    </div>
    <div class="badan">
        <?php if (empty($data)): ?>
            <div class="kosong">
                <div class="ikon-bulat"><?= ikon('kunjungan', 30) ?></div>
                Belum ada data kunjungan pada periode ini.
            </div>
        <?php else: ?>
            <div class="tabel-bungkus">
                <table class="rs-table">
                    <thead>
                        <tr>
                            <th style="width:56px;">No</th>
                            <th>Tanggal</th>
                            <th>No RM</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Poliklinik</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td style="color:var(--ink-500);"><?= $i + 1 ?></td>
                                <td><?= e(tanggalID($row['tanggal_kunjungan'] ?? '')) ?></td>
                                <td><?= e($row['no_rm'] ?? '-') ?></td>
                                <td><strong><?= e($row['nama_pasien'] ?? '-') ?></strong></td>
                                <td><?= e($row['nama_dokter'] ?? '-') ?></td>
                                <td><?= e($row['nama_poli'] ?? '-') ?></td>
                                <td><span class="badge-rs <?= e(warnaStatus($row['status'] ?? '')) ?>"><?= e($row['status'] ?? '-') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
