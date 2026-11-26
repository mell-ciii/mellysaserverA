<?php
/**
 * modules/pasien/tambah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form tambah pasien baru, dengan opsi sekaligus membuat akun login.
 * Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Tambah Pasien';
$halaman_aktif = 'pasien';
$crumb         = 'Data Master &middot; <a href="index.php">Pasien</a> &middot; Tambah';

$error = '';
$form  = [
    'no_rm'             => '',
    'nama_pasien'       => '',
    'jenis_kelamin'     => '',
    'nik'               => '',
    'tanggal_lahir'     => '',
    'alamat'            => '',
    'no_hp'             => '',
    'id_asuransi'       => '',
    'no_kartu_asuransi' => '',
    'username'          => '',
    'password'          => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'no_rm'             => trim($_POST['no_rm'] ?? ''),
        'nama_pasien'       => trim($_POST['nama_pasien'] ?? ''),
        'jenis_kelamin'     => trim($_POST['jenis_kelamin'] ?? ''),
        'nik'               => trim($_POST['nik'] ?? ''),
        'tanggal_lahir'     => trim($_POST['tanggal_lahir'] ?? ''),
        'alamat'            => trim($_POST['alamat'] ?? ''),
        'no_hp'             => trim($_POST['no_hp'] ?? ''),
        'id_asuransi'       => trim($_POST['id_asuransi'] ?? ''),
        'no_kartu_asuransi' => trim($_POST['no_kartu_asuransi'] ?? ''),
        'username'          => trim($_POST['username'] ?? ''),
        'password'          => (string) ($_POST['password'] ?? ''),
    ];

    $hasil = apiPost('/pasien/tambah.php', $form, tokenSaat());
    tanganiUnauthorized($hasil);

    if (!empty($hasil['status'])) {
        setFlash('sukses', $hasil['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasil['message'] ?? 'Gagal menambah pasien.';
}

// --- Ambil daftar asuransi untuk pilihan (select) ---
$hasilAsr = apiGet('/asuransi/index.php', tokenSaat());
tanganiUnauthorized($hasilAsr);
$asuransi = (!empty($hasilAsr['status']) && is_array($hasilAsr['data'])) ? $hasilAsr['data'] : [];

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Tambah Pasien</h2>
        <p>Lengkapi data pasien baru di bawah ini.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline"><?= ikon('kembali', 18) ?> Kembali</a>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($error) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas" style="max-width:860px;">
    <div class="kepala"><h3>Form Pasien</h3></div>
    <div class="badan">
        <form method="post" action="">
            <div class="form-grid">
                <div class="field">
                    <label>No. Rekam Medis <span class="wajib">*</span></label>
                    <input type="text" name="no_rm" value="<?= e($form['no_rm']) ?>" placeholder="contoh: RM-0001" required>
                </div>
                <div class="field">
                    <label>Nama Pasien <span class="wajib">*</span></label>
                    <input type="text" name="nama_pasien" value="<?= e($form['nama_pasien']) ?>" placeholder="Nama lengkap pasien" required>
                </div>
                <div class="field">
                    <label>Jenis Kelamin <span class="wajib">*</span></label>
                    <select name="jenis_kelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="L" <?= $form['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= $form['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="field">
                    <label>NIK</label>
                    <input type="text" name="nik" value="<?= e($form['nik']) ?>" placeholder="Nomor Induk Kependudukan">
                </div>
                <div class="field">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="<?= e($form['tanggal_lahir']) ?>">
                </div>
                <div class="field">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" value="<?= e($form['no_hp']) ?>" placeholder="contoh: 0812xxxxxxx">
                </div>
                <div class="field penuh">
                    <label>Alamat</label>
                    <textarea name="alamat" placeholder="Alamat tempat tinggal pasien"><?= e($form['alamat']) ?></textarea>
                </div>
                <div class="field">
                    <label>Asuransi</label>
                    <select name="id_asuransi">
                        <option value="">Umum / tiada</option>
                        <?php foreach ($asuransi as $a): ?>
                            <option value="<?= (int) $a['id_asuransi'] ?>" <?= (string) $form['id_asuransi'] === (string) $a['id_asuransi'] ? 'selected' : '' ?>>
                                <?= e($a['nama_asuransi'] ?? '-') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>No. Kartu Asuransi</label>
                    <input type="text" name="no_kartu_asuransi" value="<?= e($form['no_kartu_asuransi']) ?>" placeholder="Nomor kartu asuransi">
                </div>
            </div>

            <div style="margin-top:26px;padding-top:20px;border-top:1px solid var(--line);">
                <h3 style="font-size:14.5px;">Buat Akun Login (opsional)</h3>
                <div class="sub" style="font-size:12px;color:var(--ink-500);margin-bottom:14px;">Isi bila pasien perlu memiliki akun untuk masuk ke sistem.</div>
                <div class="form-grid">
                    <div class="field">
                        <label>Username</label>
                        <input type="text" name="username" value="<?= e($form['username']) ?>" placeholder="Username untuk login">
                    </div>
                    <div class="field">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter">
                        <div class="petunjuk">Wajib diisi bila username diisi. Minimal 6 karakter.</div>
                    </div>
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
