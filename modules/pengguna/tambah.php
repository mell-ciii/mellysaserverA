<?php
/**
 * modules/pengguna/tambah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form tambah pengguna baru. Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Tambah Pengguna';
$halaman_aktif = 'pengguna';
$crumb         = 'Data Master &middot; <a href="index.php">Pengguna</a> &middot; Tambah';

$error = '';
$form  = [
    'username'     => '',
    'nama_lengkap' => '',
    'role'         => '',
    'status'       => 'aktif',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'username'     => trim($_POST['username'] ?? ''),
        'password'     => (string) ($_POST['password'] ?? ''),
        'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
        'role'         => trim($_POST['role'] ?? ''),
        'status'       => trim($_POST['status'] ?? 'aktif'),
    ];

    $hasil = apiPost('/pengguna/tambah.php', $form, tokenSaat());
    tanganiUnauthorized($hasil);

    if (!empty($hasil['status'])) {
        setFlash('sukses', $hasil['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasil['message'] ?? 'Gagal menambah pengguna.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Tambah Pengguna</h2>
        <p>Lengkapi data akun pengguna baru di bawah ini.</p>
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
                    <label>Username <span class="wajib">*</span></label>
                    <input type="text" name="username" value="<?= e($form['username']) ?>" placeholder="contoh: admin2" required>
                </div>
                <div class="field">
                    <label>Password <span class="wajib">*</span></label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                    <div class="petunjuk">Minimal 6 karakter.</div>
                </div>
                <div class="field penuh">
                    <label>Nama Lengkap <span class="wajib">*</span></label>
                    <input type="text" name="nama_lengkap" value="<?= e($form['nama_lengkap']) ?>" placeholder="Nama lengkap pengguna" required>
                </div>
                <div class="field">
                    <label>Role <span class="wajib">*</span></label>
                    <select name="role" required>
                        <option value="">-- Pilih --</option>
                        <option value="admin"  <?= $form['role'] === 'admin'  ? 'selected' : '' ?>>admin</option>
                        <option value="dokter" <?= $form['role'] === 'dokter' ? 'selected' : '' ?>>dokter</option>
                        <option value="pasien" <?= $form['role'] === 'pasien' ? 'selected' : '' ?>>pasien</option>
                    </select>
                </div>
                <div class="field">
                    <label>Status</label>
                    <select name="status">
                        <option value="aktif"    <?= $form['status'] === 'aktif'    ? 'selected' : '' ?>>aktif</option>
                        <option value="nonaktif" <?= $form['status'] === 'nonaktif' ? 'selected' : '' ?>>nonaktif</option>
                    </select>
                </div>
            </div>
            <div style="margin-top:22px;display:flex;gap:12px;">
                <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('cek', 18) ?> Simpan</button>
                <a href="index.php" class="btn-rs btn-rs-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
