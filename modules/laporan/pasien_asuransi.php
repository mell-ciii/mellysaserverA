<?php
/**
 * modules/laporan/pasien_asuransi.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Laporan daftar pasien beserta asuransi dan nomor kartunya. Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Pasien & Asuransi';
$halaman_aktif = 'laporan';
$crumb         = 'Layanan &middot; <a href="index.php">Laporan</a> &middot; Pasien &amp; Asuransi';

// --- Ambil data dari web service ---
$hasil = apiGet('/laporan/pasien_asuransi.php', tokenSaat());
tanganiUnauthorized($hasil);

$data  = (!empty($hasil['status']) && is_array($hasil['data'])) ? $hasil['data'] : [];
$pesan = empty($hasil['status']) ? ($hasil['message'] ?? 'Gagal memuat data.') : '';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Laporan Pasien &amp; Asuransi</h2>
        <p>Daftar pasien beserta asuransi dan nomor kartu yang terdaftar.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline no-print"><?= ikon('kembali', 18) ?> Kembali</a>
        <button type="button" class="btn-rs btn-rs-emas no-print" onclick="window.print()"><?= ikon('cetak', 18) ?> Cetak</button>
    </div>
</div>

<div class="cetak-judul">
    <h2><?= e(APP_NAME) ?></h2>
    <h3>Laporan Pasien &amp; Asuransi</h3>
    <p>Dicetak: <?= date('d M Y') ?></p>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert-rs gagal no-print"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($pesan) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas">
    <div class="kepala">
        <div>
            <h3>Daftar Pasien &amp; Asuransi</h3>
            <div class="sub">Total <?= count($data) ?> pasien</div>
        </div>
    </div>
    <div class="badan">
        <?php if (empty($data)): ?>
            <div class="kosong">
                <div class="ikon-bulat"><?= ikon('asuransi', 30) ?></div>
                Belum ada data pasien &amp; asuransi.
            </div>
        <?php else: ?>
            <div class="tabel-bungkus">
                <table class="rs-table">
                    <thead>
                        <tr>
                            <th style="width:56px;">No</th>
                            <th>No RM</th>
                            <th>Nama Pasien</th>
                            <th>L/P</th>
                            <th>Asuransi</th>
                            <th>No Kartu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $i => $row): ?>
                            <?php
                            // Tampilkan jenis kelamin dalam bentuk teks lengkap
                            $jk = strtolower(trim((string) ($row['jenis_kelamin'] ?? '')));
                            $jkTeks = ($jk === 'l' || $jk === 'laki-laki' || $jk === 'lakilaki') ? 'Laki-laki'
                                    : (($jk === 'p' || $jk === 'perempuan') ? 'Perempuan' : '-');
                            ?>
                            <tr>
                                <td style="color:var(--ink-500);"><?= $i + 1 ?></td>
                                <td><?= e($row['no_rm'] ?? '-') ?></td>
                                <td><strong><?= e($row['nama_pasien'] ?? '-') ?></strong></td>
                                <td><?= e($jkTeks) ?></td>
                                <td>
                                    <?php if (!empty($row['nama_asuransi'])): ?>
                                        <?= e($row['nama_asuransi']) ?>
                                    <?php else: ?>
                                        <span class="badge-rs secondary">Umum</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($row['no_kartu_asuransi'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
