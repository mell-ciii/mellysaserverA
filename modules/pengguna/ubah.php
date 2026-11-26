<?php
/**
 * modules/pengguna/ubah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form ubah pengguna. Password opsional: hanya diubah bila diisi.
 * Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Ubah Pengguna';
$halaman_aktif = 'pengguna';
$crumb         = 'Data Master &middot; <a href="index.php">Pengguna</a> &middot; Ubah';

$id    = (int) ($_GET['id'] ?? 0);
$error = '';

if ($id <= 0) {
    setFlash('gagal', 'ID pengguna tidak valid.');
    header('Location: index.php');
    exit;
}

// --- Ambil data lama ---
$hasil = apiGet('/pengguna/detail.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

if (empty($hasil['status'])) {
    setFlash('gagal', $hasil['message'] ?? 'Data pengguna tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$form = $hasil['data'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kirim = [
        'username'     => trim($_POST['username'] ?? ''),
        'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
        'role'         => trim($_POST['role'] ?? ''),
        'status'       => trim($_POST['status'] ?? ''),
        'password'     => (string) ($_POST['password'] ?? ''),
    ];

    $form = array_merge($form, $kirim);

    $hasilUbah = apiPut('/pengguna/ubah.php?id=' . $id, $kirim, tokenSaat());
    tanganiUnauthorized($hasilUbah);

    if (!empty($hasilUbah['status'])) {
        setFlash('sukses', $hasilUbah['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasilUbah['message'] ?? 'Gagal mengubah pengguna.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Ubah Pengguna</h2>
        <p>Perbarui informasi akun pengguna.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline"><?= ikon('kembali', 18) ?> Kembali</a>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($error) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas" style="max-width:760px;">
    <div class="kepala"><h3>Form Pengguna</h3></div>
    <div class="badan">
        <form method="post" action="">
            <div class="form-grid">
                <div class="field">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= e($form['username'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="<?= e($form['nama_lengkap'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="admin"  <?= ($form['role'] ?? '') === 'admin'  ? 'selected' : '' ?>>admin</option>
                        <option value="dokter" <?= ($form['role'] ?? '') === 'dokter' ? 'selected' : '' ?>>dokter</option>
                        <option value="pasien" <?= ($form['role'] ?? '') === 'pasien' ? 'selected' : '' ?>>pasien</option>
                    </select>
                </div>
                <div class="field">
                    <label>Status</label>
                    <select name="status">
                        <option value="aktif"    <?= ($form['status'] ?? '') === 'aktif'    ? 'selected' : '' ?>>aktif</option>
                        <option value="nonaktif" <?= ($form['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>nonaktif</option>
                    </select>
                </div>
                <div class="field penuh">
                    <label>Password Baru (opsional)</label>
                    <input type="password" name="password" placeholder="Biarkan kosong bila tidak ingin mengubah password">
                    <div class="petunjuk">Biarkan kosong bila tidak ingin mengubah password.</div>
                </div>
            </div>
            <div style="margin-top:22px;display:flex;gap:12px;">
                <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cek', 18) ?> Simpan Perubahan</button>
                <a href="index.php" class="btn-rs btn-rs-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
