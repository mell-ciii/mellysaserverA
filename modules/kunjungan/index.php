<?php
/**
 * modules/kunjungan/index.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Menampilkan daftar kunjungan SESUAI ROLE (server sudah membatasi):
 *   - admin  : seluruh kunjungan, boleh tambah/ubah/hapus
 *   - dokter : hanya kunjungan miliknya, boleh isi pemeriksaan
 *   - pasien : hanya kunjungan sendiri, boleh daftar kunjungan baru
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'dokter', 'pasien');

$halaman       = 'Kunjungan';
$halaman_aktif = 'kunjungan';
$crumb         = 'Layanan &middot; Daftar kunjungan';

// --- Filter dari query string ---
$q      = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$dari   = trim($_GET['dari'] ?? '');
$sampai = trim($_GET['sampai'] ?? '');

// Susun parameter hanya yang terisi
$params = [];
if ($q !== '')      { $params['q'] = $q; }
if ($status !== '') { $params['status'] = $status; }
if ($dari !== '')   { $params['dari'] = $dari; }
if ($sampai !== '') { $params['sampai'] = $sampai; }

$path  = '/kunjungan/index.php' . ($params ? '?' . http_build_query($params) : '');
$hasil = apiGet($path, tokenSaat());
tanganiUnauthorized($hasil);

$data  = (!empty($hasil['status']) && is_array($hasil['data'])) ? $hasil['data'] : [];
$pesan = empty($hasil['status']) ? ($hasil['message'] ?? 'Gagal memuat data.') : '';

// Teks judul & tombol berbeda per role
if (bolehRole('admin')) {
    $deskripsi = 'Pantau dan kelola seluruh data kunjungan pasien.';
} elseif (bolehRole('dokter')) {
    $deskripsi = 'Daftar kunjungan pasien yang menjadi tanggung jawab Anda.';
} else {
    $deskripsi = 'Riwayat dan jadwal kunjungan Anda.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Data Kunjungan</h2>
        <p><?= e($deskripsi) ?></p>
    </div>
    <div class="aksi">
        <?php if (bolehRole('admin')): ?>
            <a href="<?= e(BASE_URL) ?>/modules/kunjungan/tambah.php" class="btn-rs btn-rs-utama"><?= ikon('plus', 18) ?> Tambah Kunjungan</a>
        <?php elseif (bolehRole('pasien')): ?>
            <a href="<?= e(BASE_URL) ?>/modules/kunjungan/tambah.php" class="btn-rs btn-rs-utama"><?= ikon('plus', 18) ?> Daftar Kunjungan Baru</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($pesan) ?></span></div>
<?php endif; ?>

<!-- Panel filter -->
<div class="rs-card" style="margin-bottom:18px;">
    <div class="badan">
        <form method="get" action="">
            <div class="form-grid">
                <div class="field">
                    <label>Cari</label>
                    <div class="kotak-cari">
                        <span class="ic"><?= ikon('cari', 17) ?></span>
                        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Nama pasien / No. RM...">
                    </div>
                </div>
                <div class="field">
                    <label>Status</label>
                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="menunggu"  <?= $status === 'menunggu'  ? 'selected' : '' ?>>Menunggu</option>
                        <option value="diperiksa" <?= $status === 'diperiksa' ? 'selected' : '' ?>>Diperiksa</option>
                        <option value="selesai"   <?= $status === 'selesai'   ? 'selected' : '' ?>>Selesai</option>
                        <option value="batal"     <?= $status === 'batal'     ? 'selected' : '' ?>>Batal</option>
                    </select>
                </div>
                <div class="field">
                    <label>Dari Tanggal</label>
                    <input type="date" name="dari" value="<?= e($dari) ?>">
                </div>
                <div class="field">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="sampai" value="<?= e($sampai) ?>">
                </div>
            </div>
            <div style="margin-top:16px;display:flex;gap:10px;">
                <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cari', 18) ?> Terapkan</button>
                <a href="index.php" class="btn-rs btn-rs-outline"><?= ikon('kembali', 18) ?> Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="rs-card garis-emas">
    <div class="kepala">
        <div>
            <h3>Daftar Kunjungan</h3>
            <div class="sub">Total <?= count($data) ?> kunjungan</div>
        </div>
    </div>
    <div class="badan">
        <?php if (empty($data)): ?>
            <div class="kosong">
                <div class="ikon-bulat"><?= ikon('kunjungan', 30) ?></div>
                Belum ada data kunjungan.
            </div>
        <?php else: ?>
            <div class="tabel-bungkus">
                <table class="rs-table">
                    <thead>
                        <tr>
                            <th style="width:56px;">No</th>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Poliklinik</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <?php if (bolehRole('admin', 'dokter')): ?><th class="kolom-aksi">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td style="color:var(--ink-500);"><?= $i + 1 ?></td>
                                <td><?= e(tanggalID($row['tanggal_kunjungan'] ?? '')) ?></td>
                                <td>
                                    <strong><?= e($row['nama_pasien'] ?? '-') ?></strong><br>
                                    <small style="color:var(--ink-500);"><?= e($row['no_rm'] ?? '-') ?></small>
                                </td>
                                <td><?= e($row['nama_dokter'] ?? '-') ?></td>
                                <td><?= e($row['nama_poli'] ?? '-') ?></td>
                                <td style="color:var(--ink-500);"><?= e($row['keluhan'] ?? '-') ?></td>
                                <td><span class="badge-rs <?= e(warnaStatus($row['status'] ?? '')) ?>"><?= e($row['status'] ?? '-') ?></span></td>
                                <?php if (bolehRole('admin')): ?>
                                    <td class="kolom-aksi">
                                        <a class="btn-rs btn-rs-outline btn-rs-kecil" href="ubah.php?id=<?= (int) $row['id_kunjungan'] ?>"><?= ikon('edit', 15) ?> Ubah</a>
                                        <a class="btn-rs btn-rs-danger btn-rs-kecil" href="hapus.php?id=<?= (int) $row['id_kunjungan'] ?>"
                                           data-konfirmasi="Hapus kunjungan pasien &quot;<?= e($row['nama_pasien'] ?? '') ?>&quot;?"><?= ikon('hapus', 15) ?> Hapus</a>
                                    </td>
                                <?php elseif (bolehRole('dokter')): ?>
                                    <td class="kolom-aksi">
                                        <a class="btn-rs btn-rs-utama btn-rs-kecil" href="ubah.php?id=<?= (int) $row['id_kunjungan'] ?>"><?= ikon('edit', 15) ?> Periksa/Isi</a>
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
