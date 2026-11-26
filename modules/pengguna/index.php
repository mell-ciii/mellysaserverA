<?php
/**
 * modules/pengguna/index.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Daftar pengguna (akun login). Mendukung pencarian ?q= dan
 * filter role ?role=. Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Pengguna';
$halaman_aktif = 'pengguna';
$crumb         = 'Data Master &middot; Data pengguna';

// --- Susun parameter pencarian & filter lalu panggil web service ---
$q    = trim($_GET['q'] ?? '');
$role = trim($_GET['role'] ?? '');

$param = [];
if ($q !== '')    $param[] = 'q=' . urlencode($q);
if ($role !== '') $param[] = 'role=' . urlencode($role);
$path = '/pengguna/index.php' . (!empty($param) ? '?' . implode('&', $param) : '');

$hasil = apiGet($path, tokenSaat());
tanganiUnauthorized($hasil);

$data  = (!empty($hasil['status']) && is_array($hasil['data'])) ? $hasil['data'] : [];
$pesan = empty($hasil['status']) ? ($hasil['message'] ?? 'Gagal memuat data.') : '';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Data Pengguna</h2>
        <p>Kelola akun pengguna yang dapat mengakses sistem.</p>
    </div>
    <div class="aksi">
        <a href="<?= e(BASE_URL) ?>/modules/pengguna/tambah.php" class="btn-rs btn-rs-utama"><?= ikon('plus', 18) ?> Tambah Pengguna</a>
    </div>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($pesan) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas">
    <div class="kepala">
        <div>
            <h3>Daftar Pengguna</h3>
            <div class="sub">Total <?= count($data) ?> pengguna</div>
        </div>
        <form method="get" style="margin-left:auto;display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <div class="field" style="margin:0;">
                <select name="role" onchange="this.form.submit()" style="min-width:160px;">
                    <option value="">Semua Role</option>
                    <option value="admin"  <?= $role === 'admin'  ? 'selected' : '' ?>>admin</option>
                    <option value="dokter" <?= $role === 'dokter' ? 'selected' : '' ?>>dokter</option>
                    <option value="pasien" <?= $role === 'pasien' ? 'selected' : '' ?>>pasien</option>
                </select>
            </div>
            <div class="kotak-cari" style="max-width:240px;width:100%;">
                <span class="ic"><?= ikon('cari', 17) ?></span>
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari username / nama...">
            </div>
        </form>
    </div>
    <div class="badan">
        <?php if (empty($data)): ?>
            <div class="kosong">
                <div class="ikon-bulat"><?= ikon('pengguna', 30) ?></div>
                Belum ada data pengguna.
            </div>
        <?php else: ?>
            <div class="tabel-bungkus">
                <table class="rs-table">
                    <thead>
                        <tr>
                            <th style="width:56px;">No</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th class="kolom-aksi">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td style="color:var(--ink-500);"><?= $i + 1 ?></td>
                                <td><strong><?= e($row['username'] ?? '-') ?></strong></td>
                                <td><?= e($row['nama_lengkap'] ?? '-') ?></td>
                                <td><span class="badge-rs gold"><?= e($row['role'] ?? '-') ?></span></td>
                                <td><span class="badge-rs <?= e(warnaStatus($row['status'] ?? '')) ?>"><?= e($row['status'] ?? '-') ?></span></td>
                                <td><?= e(tanggalID($row['created_at'] ?? '')) ?></td>
                                <td class="kolom-aksi">
                                    <a class="btn-rs btn-rs-outline btn-rs-kecil" href="ubah.php?id=<?= (int) $row['id_pengguna'] ?>"><?= ikon('edit', 15) ?> Ubah</a>
                                    <a class="btn-rs btn-rs-danger btn-rs-kecil" href="hapus.php?id=<?= (int) $row['id_pengguna'] ?>"
                                       data-konfirmasi="Hapus pengguna &quot;<?= e($row['username'] ?? '') ?>&quot;?"><?= ikon('hapus', 15) ?> Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
