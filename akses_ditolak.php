<?php
/**
 * akses_ditolak.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Halaman yang muncul bila role pengguna tidak berhak membuka
 * sebuah modul (pemblokiran akses URL langsung di sisi UI).
 */

require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/includes/icons.php';

$halaman       = 'Akses Ditolak';
$halaman_aktif = '';

require_once __DIR__ . '/includes/header.php';
?>
<div class="tolak-wrap" style="min-height:auto;padding:24px 0;">
    <div class="tolak-kartu">
        <div class="ikon-bulat"><?= ikon('peringatan', 42) ?></div>
        <h1>Akses Ditolak</h1>
        <p>
            Maaf, role <strong><?= e(roleSaat()) ?></strong> tidak memiliki hak untuk membuka
            halaman ini. Silakan kembali ke dashboard atau hubungi administrator.
        </p>
        <div style="margin-top:22px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="<?= e(BASE_URL) ?>/dashboard.php" class="btn-rs btn-rs-utama"><?= ikon('dashboard', 18) ?> Ke Dashboard</a>
            <a href="<?= e(BASE_URL) ?>/logout.php" class="btn-rs btn-rs-outline"><?= ikon('logout', 18) ?> Logout</a>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
