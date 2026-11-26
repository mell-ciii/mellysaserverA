<?php
/**
 * modules/asuransi/index.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Menampilkan daftar asuransi. Tombol tambah/ubah/hapus hanya
 * muncul untuk admin (RBAC di sisi UI).
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'dokter', 'pasien'); // semua role boleh melihat

$halaman       = 'Asuransi';
$halaman_aktif = 'asuransi';
$crumb         = 'Data Master &middot; Daftar asuransi';

// --- Ambil data dari web service ---
$q        = trim($_GET['q'] ?? '');
$path     = '/asuransi/index.php' . ($q !== '' ? '?q=' . urlencode($q) : '');
$hasil    = apiGet($path, tokenSaat());
tanganiUnauthorized($hasil);

$data   = (!empty($hasil['status']) && is_array($hasil['data'])) ? $hasil['data'] : [];
$pesan  = empty($hasil['status']) ? ($hasil['message'] ?? 'Gagal memuat data.') : '';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Data Asuransi</h2>
        <p>Daftar asuransi/penjamin yang bekerja sama dengan rumah sakit.</p>
    </div>
    <div class="aksi">
        <?php if (bolehRole('admin')): ?>
            <a href="<?= e(BASE_URL) ?>/modules/asuransi/tambah.php" class="btn-rs btn-rs-utama"><?= ikon('plus', 18) ?> Tambah Asuransi</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($pesan) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas">
    <div class="kepala">
        <div>
            <h3>Daftar Asuransi</h3>
            <div class="sub">Total <?= count($data) ?> asuransi</div>
        </div>
        <form method="get" class="kotak-cari" style="margin-left:auto;max-width:280px;width:100%;">
            <span class="ic"><?= ikon('cari', 17) ?></span>
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama / jenis...">
        </form>
    </div>
    <div class="badan">
        <?php if (empty($data)): ?>
            <div class="kosong">
                <div class="ikon-bulat"><?= ikon('asuransi', 30) ?></div>
                Belum ada data asuransi.
            </div>
        <?php else: ?>
            <div class="tabel-bungkus">
                <table class="rs-table">
                    <thead>
                        <tr>
                            <th style="width:56px;">No</th>
                            <th>Nama Asuransi</th>
                            <th>Jenis</th>
                            <th>No Kontak</th>
                            <th>Keterangan</th>
                            <?php if (bolehRole('admin')): ?><th class="kolom-aksi">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td style="color:var(--ink-500);"><?= $i + 1 ?></td>
                                <td><strong><?= e($row['nama_asuransi'] ?? '-') ?></strong></td>
                                <td>
                                    <?php if (!empty($row['jenis'])): ?>
                                        <span class="badge-rs info"><?= e($row['jenis']) ?></span>
                                    <?php else: ?>
                                        <span style="color:var(--ink-300);">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($row['no_kontak'] ?? '-') ?></td>
                                <td style="color:var(--ink-500);"><?= e($row['keterangan'] ?? '-') ?></td>
                                <?php if (bolehRole('admin')): ?>
                                    <td class="kolom-aksi">
                                        <a class="btn-rs btn-rs-outline btn-rs-kecil" href="ubah.php?id=<?= (int) $row['id_asuransi'] ?>"><?= ikon('edit', 15) ?> Ubah</a>
                                        <a class="btn-rs btn-rs-danger btn-rs-kecil" href="hapus.php?id=<?= (int) $row['id_asuransi'] ?>"
                                           data-konfirmasi="Hapus asuransi &quot;<?= e($row['nama_asuransi'] ?? '') ?>&quot;?"><?= ikon('hapus', 15) ?> Hapus</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
