<?php
/**
 * includes/sidebar.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Menu samping yang menyesuaikan role (RBAC):
 *  - admin  : semua modul
 *  - dokter : lihat data + kunjungan + laporan
 *  - pasien : lihat data + kunjungan sendiri
 */

if (!function_exists('ikon')) {
    require_once __DIR__ . '/icons.php';
}

$halaman_aktif = $halaman_aktif ?? '';

// Susun menu: [id, label, ikon, url, daftar role yang boleh melihat]
$menuUtama = [
    ['dashboard', 'Dashboard', 'dashboard', BASE_URL . '/dashboard.php', ['admin', 'dokter', 'pasien']],
];

$menuMaster = [
    ['poliklinik', 'Poliklinik', 'poliklinik', BASE_URL . '/modules/poliklinik/index.php', ['admin', 'dokter', 'pasien']],
    ['dokter',     'Dokter',     'dokter',     BASE_URL . '/modules/dokter/index.php',     ['admin', 'dokter', 'pasien']],
    ['pasien',     'Pasien',     'pasien',     BASE_URL . '/modules/pasien/index.php',     ['admin', 'dokter', 'pasien']],
    ['asuransi',   'Asuransi',   'asuransi',   BASE_URL . '/modules/asuransi/index.php',   ['admin', 'dokter', 'pasien']],
    ['pengguna',   'Pengguna',   'pengguna',   BASE_URL . '/modules/pengguna/index.php',   ['admin']],
];

$menuLayanan = [
    ['kunjungan', 'Kunjungan', 'kunjungan', BASE_URL . '/modules/kunjungan/index.php', ['admin', 'dokter', 'pasien']],
    ['laporan',   'Laporan',   'laporan',   BASE_URL . '/modules/laporan/index.php',   ['admin', 'dokter']],
];

/** Cetak satu bagian menu */
function gambarMenu($label, $daftar, $aktif, $role)
{
    // Saring menu sesuai role
    $tampil = array_filter($daftar, function ($m) use ($role) {
        return in_array($role, $m[4], true);
    });
    if (empty($tampil)) {
        return;
    }

    echo '<div class="nav-label">' . e($label) . '</div>';
    foreach ($tampil as $m) {
        $kelas = 'nav-item' . ($aktif === $m[0] ? ' aktif' : '');
        echo '<a class="' . $kelas . '" href="' . e($m[3]) . '">';
        echo '<span class="ic">' . ikon($m[2], 19) . '</span>';
        echo '<span>' . e($m[1]) . '</span>';
        echo '</a>';
    }
}
?>
<aside class="sidebar">
    <div class="brand">
        <div class="logo"><?= ikon('jantung', 24) ?></div>
        <div>
            <div class="nama"><?= e(APP_NAME) ?></div>
            <div class="sub"><?= e(APP_SHORT) ?></div>
        </div>
    </div>

    <nav class="nav-scroll">
        <?php
        gambarMenu('Menu Utama', $menuUtama, $halaman_aktif, roleSaat());
        gambarMenu('Data Master', $menuMaster, $halaman_aktif, roleSaat());
        gambarMenu('Layanan', $menuLayanan, $halaman_aktif, roleSaat());
        ?>
    </nav>

    <div class="sisi-bawah">
        Sistem Informasi Rumah Sakit<br>Tugas SOA &middot; <?= e(date('Y')) ?>
    </div>
</aside>
