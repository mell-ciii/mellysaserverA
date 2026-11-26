<?php
/**
 * modules/laporan/pasien_per_poli.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Laporan rekapitulasi jumlah pasien pada tiap poliklinik. Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Pasien per Poliklinik';
$halaman_aktif = 'laporan';
$crumb         = 'Layanan &middot; <a href="index.php">Laporan</a> &middot; Pasien per Poliklinik';

// --- Ambil data dari web service ---
$hasil = apiGet('/laporan/pasien_per_poli.php', tokenSaat());
tanganiUnauthorized($hasil);

$data  = (!empty($hasil['status']) && is_array($hasil['data'])) ? $hasil['data'] : [];
$pesan = empty($hasil['status']) ? ($hasil['message'] ?? 'Gagal memuat data.') : '';

// Jumlahkan total pasien untuk baris TOTAL
$total = 0;
foreach ($data as $row) {
    $total += (int) ($row['jumlah_pasien'] ?? 0);
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Laporan Pasien per Poliklinik</h2>
        <p>Rekapitulasi jumlah pasien pada setiap poliklinik.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline no-print"><?= ikon('kembali', 18) ?> Kembali</a>
        <button type="button" class="btn-rs btn-rs-emas no-print" onclick="window.print()"><?= ikon('cetak', 18) ?> Cetak</button>
    </div>
</div>

<div class="cetak-judul">
    <h2><?= e(APP_NAME) ?></h2>
    <h3>Laporan Pasien per Poliklinik</h3>
    <p>Dicetak: <?= date('d M Y') ?></p>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert-rs gagal no-print"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($pesan) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas">
    <div class="kepala">
        <div>
            <h3>Rekapitulasi Pasien per Poliklinik</h3>
            <div class="sub">Total <?= count($data) ?> poliklinik</div>
        </div>
    </div>
    <div class="badan">
        <?php if (empty($data)): ?>
            <div class="kosong">
                <div class="ikon-bulat"><?= ikon('poliklinik', 30) ?></div>
                Belum ada data pasien per poliklinik.
            </div>
        <?php else: ?>
            <div class="tabel-bungkus">
                <table class="rs-table">
                    <thead>
                        <tr>
                            <th style="width:56px;">No</th>
                            <th>Poliklinik</th>
                            <th>Jumlah Pasien</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td style="color:var(--ink-500);"><?= $i + 1 ?></td>
                                <td><strong><?= e($row['nama_poli'] ?? '-') ?></strong></td>
                                <td><?= (int) ($row['jumlah_pasien'] ?? 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td style="padding:13px 16px;border-top:2px solid var(--line);"></td>
                            <td style="padding:13px 16px;border-top:2px solid var(--line);"><strong>TOTAL</strong></td>
                            <td style="padding:13px 16px;border-top:2px solid var(--line);"><strong><?= $total ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
