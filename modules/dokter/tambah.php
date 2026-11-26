<?php
/**
 * modules/dokter/tambah.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form tambah dokter. Hanya admin. Menyertakan opsi pembuatan akun
 * login untuk dokter yang bersangkutan.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$halaman       = 'Tambah Dokter';
$halaman_aktif = 'dokter';
$crumb         = 'Data Master &middot; <a href="index.php">Dokter</a> &middot; Tambah';

$error = '';
$form  = [
    'id_poli'      => '',
    'nama_dokter'  => '',
    'spesialisasi' => '',
    'no_str'       => '',
    'no_hp'        => '',
    'username'     => '',
    'nama_lengkap' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'id_poli'      => (int) ($_POST['id_poli'] ?? 0),
        'nama_dokter'  => trim($_POST['nama_dokter'] ?? ''),
        'spesialisasi' => trim($_POST['spesialisasi'] ?? ''),
        'no_str'       => trim($_POST['no_str'] ?? ''),
        'no_hp'        => trim($_POST['no_hp'] ?? ''),
        'username'     => trim($_POST['username'] ?? ''),
        'password'     => (string) ($_POST['password'] ?? ''),
        'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
    ];

    $hasil = apiPost('/dokter/tambah.php', $form, tokenSaat());
    tanganiUnauthorized($hasil);

    if (!empty($hasil['status'])) {
        setFlash('sukses', $hasil['message']);
        header('Location: index.php');
        exit;
    }
    $error = $hasil['message'] ?? 'Gagal menambah dokter.';
}

// --- Ambil daftar poliklinik untuk <select> ---
$hasilPoli = apiGet('/poliklinik/index.php', tokenSaat());
tanganiUnauthorized($hasilPoli);
$dataPoli  = (!empty($hasilPoli['status']) && is_array($hasilPoli['data'])) ? $hasilPoli['data'] : [];

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Tambah Dokter</h2>
        <p>Lengkapi data dokter baru di bawah ini.</p>
    </div>
    <div class="aksi">
        <a href="index.php" class="btn-rs btn-rs-outline"><?= ikon('kembali', 18) ?> Kembali</a>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert-rs gagal"><span class="ic"><?= ikon('peringatan', 20) ?></span><span><?= e($error) ?></span></div>
<?php endif; ?>

<div class="rs-card garis-emas" style="max-width:860px;">
    <div class="kepala"><h3>Form Dokter</h3></div>
    <div class="badan">
        <form method="post" action="">
            <div class="form-grid">
                <div class="field penuh">
                    <label>Poliklinik <span class="wajib">*</span></label>
                    <select name="id_poli" required>
                        <option value="">-- Pilih Poliklinik --</option>
                        <?php foreach ($dataPoli as $poli): ?>
                            <option value="<?= (int) $poli['id_poli'] ?>" <?= ((int) $form['id_poli'] === (int) $poli['id_poli']) ? 'selected' : '' ?>>
                                <?= e($poli['nama_poli'] ?? '-') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field penuh">
                    <label>Nama Dokter <span class="wajib">*</span></label>
                    <input type="text" name="nama_dokter" value="<?= e($form['nama_dokter']) ?>" placeholder="contoh: dr. Andi Saputra" required>
                </div>
                <div class="field">
                    <label>Spesialisasi</label>
                    <input type="text" name="spesialisasi" value="<?= e($form['spesialisasi']) ?>" placeholder="contoh: Penyakit Dalam">
                </div>
                <div class="field">
                    <label>No STR</label>
                    <input type="text" name="no_str" value="<?= e($form['no_str']) ?>" placeholder="Nomor Surat Tanda Registrasi">
                </div>
                <div class="field penuh">
                    <label>No HP</label>
                    <input type="text" name="no_hp" value="<?= e($form['no_hp']) ?>" placeholder="contoh: 0812xxxxxxx">
                </div>
            </div>

            <div style="margin-top:26px;padding-top:20px;border-top:1px dashed var(--line);">
                <h3 style="font-size:14.5px;margin-bottom:4px;"><?= ikon('tambah-user', 17) ?> Buat Akun Login (opsional)</h3>
                <p class="petunjuk" style="font-size:12px;color:var(--ink-500);margin:0 0 16px;">
                    Kosongkan bila dokter tidak perlu akun login. Bila username diisi, maka password dan nama lengkap wajib diisi.
                </p>
                <div class="form-grid">
                    <div class="field">
                        <label>Username</label>
                        <input type="text" name="username" value="<?= e($form['username']) ?>" placeholder="username untuk login">
                    </div>
                    <div class="field">
                        <label>Password</label>
                        <input type="password" name="password" value="" placeholder="password login">
                    </div>
                    <div class="field penuh">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="<?= e($form['nama_lengkap']) ?>" placeholder="nama lengkap pengguna akun">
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
