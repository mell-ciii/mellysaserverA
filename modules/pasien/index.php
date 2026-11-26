<?php
/**
 * modules/pasien/index.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Halaman data pasien dengan dua tampilan:
 *  - admin & dokter : tabel daftar pasien (tombol tambah/ubah/hapus
 *    hanya muncul untuk admin).
 *  - pasien         : kartu profil miliknya sendiri.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'dokter', 'pasien');

$halaman       = 'Pasien';
$halaman_aktif = 'pasien';
$crumb         = 'Data Master &middot; Data pasien';

// Tentukan mode tampilan berdasarkan role
$modeTabel = bolehRole('admin', 'dokter');

if ($modeTabel) {
    // --- Mode tabel: ambil daftar pasien dari web service ---
    $q     = trim($_GET['q'] ?? '');
    $path  = '/pasien/index.php' . ($q !== '' ? '?q=' . urlencode($q) : '');
    $hasil = apiGet($path, tokenSaat());
    tanganiUnauthorized($hasil);

    $data  = (!empty($hasil['status']) && is_array($hasil['data'])) ? $hasil['data'] : [];
    $pesan = empty($hasil['status']) ? ($hasil['message'] ?? 'Gagal memuat data.') : '';
} else {
    // --- Mode kartu: pasien melihat profilnya sendiri ---
    $idPasien  = idPasienSaat();
    $pesanKartu = '';
    $diri       = [];

    if ($idPasien <= 0) {
        $pesanKartu = 'Akun Anda belum tertaut ke data pasien.';
    } else {
        $hasil = apiGet('/pasien/detail.php?id=' . $idPasien, tokenSaat());
        tanganiUnauthorized($hasil);
        $diri       = (!empty($hasil['status']) && is_array($hasil['data'])) ? $hasil['data'] : [];
        $pesanKartu = empty($hasil['status']) ? ($hasil['message'] ?? 'Gagal memuat data pasien.') : '';
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<?php if ($modeTabel): ?>

    <div class="page-head">
        <div class="teks">
            <h2>Data Pasien</h2>
            <p>Daftar pasien yang terdaftar di rumah sakit.</p>
        </div>
        <div class="aksi">
            <?php if (bolehRole('admin')): ?>
                <a href="<?= e(BASE_URL) ?>/modules/pasien/tambah.php" class="btn-rs btn-rs-utama"><?= ikon('plus', 18) ?> Tambah Pasien</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($pesan) ?></span></div>
    <?php endif; ?>

    <div class="rs-card garis-emas">
        <div class="kepala">
            <div>
                <h3>Daftar Pasien</h3>
                <div class="sub">Total <?= count($data) ?> pasien</div>
            </div>
            <form method="get" class="kotak-cari" style="margin-left:auto;max-width:280px;width:100%;">
                <span class="ic"><?= ikon('cari', 17) ?></span>
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama / no. RM / NIK...">
            </form>
        </div>
        <div class="badan">
            <?php if (empty($data)): ?>
                <div class="kosong">
                    <div class="ikon-bulat"><?= ikon('pasien', 30) ?></div>
                    Belum ada data pasien.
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
                                <th>No HP</th>
                                <th>Asuransi</th>
                                <?php if (bolehRole('admin')): ?><th class="kolom-aksi">Aksi</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data as $i => $row): ?>
                                <tr>
                                    <td style="color:var(--ink-500);"><?= $i + 1 ?></td>
                                    <td><?= e($row['no_rm'] ?? '-') ?></td>
                                    <td><strong><?= e($row['nama_pasien'] ?? '-') ?></strong></td>
                                    <td><?= e($row['jenis_kelamin'] ?? '-') ?></td>
                                    <td><?= e($row['no_hp'] ?? '-') ?></td>
                                    <td><?= e(!empty($row['nama_asuransi']) ? $row['nama_asuransi'] : 'Umum') ?></td>
                                    <?php if (bolehRole('admin')): ?>
                                        <td class="kolom-aksi">
                                            <a class="btn-rs btn-rs-outline btn-rs-kecil" href="ubah.php?id=<?= (int) $row['id_pasien'] ?>"><?= ikon('edit', 15) ?> Ubah</a>
                                            <a class="btn-rs btn-rs-danger btn-rs-kecil" href="hapus.php?id=<?= (int) $row['id_pasien'] ?>"
                                               data-konfirmasi="Hapus pasien &quot;<?= e($row['nama_pasien'] ?? '') ?>&quot;?"><?= ikon('hapus', 15) ?> Hapus</a>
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

<?php else: ?>

    <div class="page-head">
        <div class="teks">
            <h2>Profil Saya</h2>
            <p>Data pasien yang tertaut dengan akun Anda.</p>
        </div>
        <div class="aksi">
            <?php if (idPasienSaat() > 0): ?>
                <a href="ubah.php?id=<?= (int) idPasienSaat() ?>" class="btn-rs btn-rs-utama"><?= ikon('edit', 18) ?> Ubah Profil Saya</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (idPasienSaat() <= 0 || $pesanKartu !== ''): ?>
        <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($pesanKartu) ?></span></div>
    <?php else: ?>
        <div class="rs-card garis-emas" style="max-width:860px;">
            <div class="kepala">
                <div>
                    <h3><?= e($diri['nama_pasien'] ?? '-') ?></h3>
                    <div class="sub">No. RM <?= e($diri['no_rm'] ?? '-') ?></div>
                </div>
                <span class="badge-rs gold" style="margin-left:auto;"><?= e($diri['jenis_kelamin'] ?? '-') ?></span>
            </div>
            <div class="badan">
                <div class="form-grid">
                    <div class="field">
                        <label>No. Rekam Medis</label>
                        <div style="font-weight:700;"><?= e($diri['no_rm'] ?? '-') ?></div>
                    </div>
                    <div class="field">
                        <label>Nama Pasien</label>
                        <div style="font-weight:700;"><?= e($diri['nama_pasien'] ?? '-') ?></div>
                    </div>
                    <div class="field">
                        <label>Jenis Kelamin</label>
                        <div><?= e($diri['jenis_kelamin'] ?? '-') ?></div>
                    </div>
                    <div class="field">
                        <label>NIK</label>
                        <div><?= e($diri['nik'] ?? '-') ?></div>
                    </div>
                    <div class="field">
                        <label>Tanggal Lahir</label>
                        <div><?= e(tanggalID($diri['tanggal_lahir'] ?? '')) ?></div>
                    </div>
                    <div class="field">
                        <label>No. HP</label>
                        <div><?= e($diri['no_hp'] ?? '-') ?></div>
                    </div>
                    <div class="field">
                        <label>Asuransi</label>
                        <div><?= e(!empty($diri['nama_asuransi']) ? $diri['nama_asuransi'] : 'Umum') ?></div>
                    </div>
                    <div class="field">
                        <label>No. Kartu Asuransi</label>
                        <div><?= e($diri['no_kartu_asuransi'] ?? '-') ?></div>
                    </div>
                    <div class="field">
                        <label>Username Akun</label>
                        <div><?= e($diri['username'] ?? '-') ?></div>
                    </div>
                    <div class="field penuh">
                        <label>Alamat</label>
                        <div><?= e($diri['alamat'] ?? '-') ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
