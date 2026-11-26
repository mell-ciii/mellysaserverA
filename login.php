<?php
/**
 * login.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Form login. Mengirim username & password ke web service Server B,
 * lalu menyimpan token dan data pengguna ke dalam session.
 */

require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/includes/icons.php';

// Bila sudah login, langsung ke dashboard
if (sudahLogin()) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

$error    = '';
$info     = $_GET['pesan'] ?? '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // Panggil endpoint login di Server B
        $hasil = apiPost('/auth/login.php', [
            'username' => $username,
            'password' => $password,
        ]);

        if (!empty($hasil['status'])) {
            // Simpan ke session (password TIDAK disimpan)
            $d = $hasil['data'];
            $_SESSION['token']        = $d['token'];
            $_SESSION['id_pengguna']  = (int) $d['id_pengguna'];
            $_SESSION['username']     = $d['username'];
            $_SESSION['nama_lengkap'] = $d['nama_lengkap'];
            $_SESSION['role']         = $d['role'];
            // Identitas tambahan bila akun tertaut ke dokter/pasien
            $_SESSION['id_dokter']    = !empty($d['id_dokter']) ? (int) $d['id_dokter'] : 0;
            $_SESSION['id_pasien']    = !empty($d['id_pasien']) ? (int) $d['id_pasien'] : 0;

            header('Location: ' . BASE_URL . '/dashboard.php');
            exit;
        }

        // Bedakan error koneksi dengan error kredensial
        $error = ((int) ($hasil['_http'] ?? 0) === 0)
            ? 'Server layanan tidak dapat dihubungi. Pastikan Server B aktif dan IP sudah benar.'
            : ($hasil['message'] ?? 'Login gagal.');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login &middot; <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
</head>
<body>
<div class="auth-wrap">

    <!-- Panel kiri: branding -->
    <section class="auth-hero">
        <div class="glow a"></div>
        <div class="glow b"></div>

        <div class="brand">
            <div class="logo"><?= ikon('jantung', 26) ?></div>
            <div>
                <div class="nama"><?= e(APP_NAME) ?></div>
                <div class="sub"><?= e(APP_SHORT) ?></div>
            </div>
        </div>

        <div>
            <h2>Selamat Datang<br>Kembali</h2>
            <p class="lead">
                Masuk untuk mengakses dashboard, mengelola data pasien, jadwal kunjungan,
                dan laporan rumah sakit sesuai hak akses Anda.
            </p>
            <div class="poin">
                <div class="p"><span class="ikon"><?= ikon('asuransi', 18) ?></span> Keamanan token &amp; hak akses berlapis</div>
                <div class="p"><span class="ikon"><?= ikon('aktivitas', 18) ?></span> Data terhubung langsung ke web service</div>
                <div class="p"><span class="ikon"><?= ikon('laporan', 18) ?></span> Laporan &amp; statistik siap cetak</div>
            </div>
        </div>

        <div class="kaki">&copy; <?= date('Y') ?> <?= e(APP_NAME) ?> &middot; Tugas Praktikum SOA</div>
    </section>

    <!-- Panel kanan: form login -->
    <section class="auth-panel">
        <div class="auth-box">
            <div class="kop">
                <h1>Masuk ke Akun</h1>
                <p>Silakan masukkan username dan password Anda.</p>
            </div>

            <?php if ($info !== ''): ?>
                <div class="alert-rs info">
                    <span class="ic"><?= ikon('info', 20) ?></span>
                    <span><?= e($info) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="alert-rs gagal">
                    <span class="ic"><?= ikon('peringatan', 20) ?></span>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="field">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= e($username) ?>" placeholder="contoh: admin" autofocus>
                </div>
                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password">
                </div>
                <button type="submit" class="btn-rs btn-rs-utama"><?= ikon('logout', 18) ?> Login</button>
            </form>

            <div class="demo-akun">
                <div class="j">Akun Demo</div>
                <div class="baris"><span>Admin</span><code>admin / admin123</code></div>
                <div class="baris"><span>Dokter</span><code>dr.budi / dokter123</code></div>
                <div class="baris"><span>Pasien</span><code>pasien.rizky / pasien123</code></div>
            </div>

            <div style="margin-top:22px;text-align:center;">
                <a href="<?= e(BASE_URL) ?>/index.php" style="color:var(--ink-500);font-size:13px;">
                    <?= ikon('kembali', 14) ?> Kembali ke halaman utama
                </a>
            </div>
        </div>
    </section>

</div>
</body>
</html>
