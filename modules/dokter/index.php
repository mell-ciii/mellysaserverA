<?php
/**
 * modules/dokter/index.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Menampilkan daftar dokter, lengkap dengan filter poliklinik dan
 * pencarian. RBAC di sisi UI:
 *  - admin  : tombol tambah + kolom aksi (ubah/hapus semua baris)
 *  - dokter : hanya tombol "Ubah Profil Saya" + badge "Anda"
 *  - pasien : hanya melihat
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'dokter', 'pasien');

$halaman       = 'Dokter';
$halaman_aktif = 'dokter';
$crumb         = 'Data Master &middot; Daftar dokter';

// --- Parameter filter (GET) ---
$q      = trim($_GET['q'] ?? '');
$idPoli = (int) ($_GET['id_poli'] ?? 0);

// --- Susun path web service ---
$params = [];
if ($q !== '') {
    $params['q'] = $q;
}
if ($idPoli > 0) {
    $params['id_poli'] = $idPoli;
}
$path = '/dokter/index.php' . (!empty($params) ? '?' . http_build_query($params) : '');

$hasil = apiGet($path, tokenSaat());
tanganiUnauthorized($hasil);

$data  = (!empty($hasil['status']) && is_array($hasil['data'])) ? $hasil['data'] : [];
$pesan = empty($hasil['status']) ? ($hasil['message'] ?? 'Gagal memuat data.') : '';

// --- Ambil daftar poliklinik untuk <select> filter ---
$hasilPoli = apiGet('/poliklinik/index.php', tokenSaat());
tanganiUnauthorized($hasilPoli);
$dataPoli  = (!empty($hasilPoli['status']) && is_array($hasilPoli['data'])) ? $hasilPoli['data'] : [];

$idPengguna = idPenggunaSaat();
$idDokter   = idDokterSaat();

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Data Dokter</h2>
        <p>Daftar dokter beserta poliklinik dan informasi kontaknya.</p>
    </div>
    <div class="aksi">
        <?php if (bolehRole('admin')): ?>
            <a href="<?= e(BASE_URL) ?>/modules/dokter/tambah.php" class="btn-rs btn-rs-utama"><?= ikon('plus', 18) ?> Tambah Dokter</a>
        <?php elseif (bolehRole('dokter') && $idDokter > 0): ?>
            <a href="ubah.php?id=<?= (int) $idDokter ?>" class="btn-rs btn-rs-emas"><?= ikon('edit', 18) ?> Ubah Profil Saya</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($pesan) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas">
    <div class="kepala">
        <div>
            <h3>Daftar Dokter</h3>
            <div class="sub">Total <?= count($data) ?> dokter</div>
        </div>
        <form method="get" style="margin-left:auto;display:flex;gap:10px;flex-wrap:wrap;">
            <div class="field" style="margin:0;min-width:190px;">
                <select name="id_poli">
                    <option value="">Semua Poliklinik</option>
                    <?php foreach ($dataPoli as $poli): ?>
                        <option value="<?= (int) $poli['id_poli'] ?>" <?= ($idPoli === (int) $poli['id_poli']) ? 'selected' : '' ?>>
                            <?= e($poli['nama_poli'] ?? '-') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="kotak-cari" style="min-width:230px;">
                <span class="ic"><?= ikon('cari', 17) ?></span>
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama / spesialisasi...">
            </div>
            <button type="submit" class="btn-rs btn-rs-outline"><?= ikon('cari', 16) ?> Filter</button>
        </form>
    </div>
    <div class="badan">
        <?php if (empty($data)): ?>
            <div class="kosong">
                <div class="ikon-bulat"><?= ikon('dokter', 30) ?></div>
                Belum ada data dokter.
            </div>
        <?php else: ?>
            <div class="tabel-bungkus">
                <table class="rs-table">
                    <thead>
                        <tr>
                            <th style="width:56px;">No</th>
                            <th>Nama Dokter</th>
                            <th>Spesialisasi</th>
                            <th>Poliklinik</th>
                            <th>No STR</th>
                            <th>No HP</th>
                            <th>Username</th>
                            <?php if (bolehRole('admin')): ?><th class="kolom-aksi">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $i => $row): ?>
                            <?php $milikSaya = ($idPengguna > 0 && (int) ($row['id_pengguna'] ?? 0) === $idPengguna); ?>
                            <tr>
                                <td style="color:var(--ink-500);"><?= $i + 1 ?></td>
                                <td>
                                    <strong><?= e($row['nama_dokter'] ?? '-') ?></strong>
                                    <?php if ($milikSaya): ?><span class="badge-rs gold" style="margin-left:6px;">Anda</span><?php endif; ?>
                                </td>
                                <td><?= e($row['spesialisasi'] ?? '-') ?></td>
                                <td><?= e($row['nama_poli'] ?? '-') ?></td>
                                <td><?= e($row['no_str'] ?? '-') ?></td>
                                <td><?= e($row['no_hp'] ?? '-') ?></td>
                                <td style="color:var(--ink-500);"><?= e($row['username'] ?? '-') ?></td>
                                <?php if (bolehRole('admin')): ?>
                                    <td class="kolom-aksi">
                                        <a class="btn-rs btn-rs-outline btn-rs-kecil" href="ubah.php?id=<?= (int) $row['id_dokter'] ?>"><?= ikon('edit', 15) ?> Ubah</a>
                                        <a class="btn-rs btn-rs-danger btn-rs-kecil" href="hapus.php?id=<?= (int) $row['id_dokter'] ?>"
                                           data-konfirmasi="Hapus dokter &quot;<?= e($row['nama_dokter'] ?? '') ?>&quot;?"><?= ikon('hapus', 15) ?> Hapus</a>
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
