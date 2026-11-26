<?php
/**
 * modules/laporan/index.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Halaman hub modul laporan. Menampilkan kartu tautan ke laporan
 * yang berhak diakses sesuai role pengguna (RBAC di sisi UI).
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin', 'dokter', 'pasien');

$halaman       = 'Laporan';
$halaman_aktif = 'laporan';
$crumb         = 'Layanan &middot; Pusat laporan';

// Daftar laporan: [berkas, judul, deskripsi, ikon, daftar role yang boleh]
$daftarLaporan = [
    ['pasien_per_poli.php',      'Pasien per Poliklinik',  'Rekapitulasi jumlah pasien pada setiap poliklinik.', 'poliklinik', ['admin']],
    ['pasien_asuransi.php',      'Pasien & Asuransi',    'Daftar pasien beserta asuransi dan nomor kartunya.', 'asuransi',   ['admin']],
    ['kunjungan_periode.php',    'Kunjungan per Periode',  'Daftar kunjungan pada rentang tanggal tertentu.',    'kunjungan',  ['admin', 'dokter']],
    ['kunjungan_per_dokter.php', 'Kunjungan per Dokter',   'Rekapitulasi jumlah kunjungan tiap dokter.',         'dokter',     ['admin']],
    ['riwayat_pasien.php',       'Riwayat Pasien',         'Riwayat kunjungan pasien beserta diagnosisnya.',     'laporan',    ['admin', 'dokter', 'pasien']],
];

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Pusat Laporan</h2>
        <p>Pilih laporan yang ingin Anda lihat. Tautan disesuaikan dengan hak akses Anda.</p>
    </div>
</div>

<div class="grid-kartu">
    <?php foreach ($daftarLaporan as $lap): ?>
        <?php if (bolehRole(...$lap[4])): ?>
            <a class="rs-card garis-emas" href="<?= e($lap[0]) ?>" style="display:block;">
                <div class="badan">
                    <div class="ikon-bulat" style="margin:0 0 14px;width:52px;height:52px;border-radius:14px;"><?= ikon($lap[3], 26) ?></div>
                    <h3 style="font-size:15.5px;"><?= e($lap[1]) ?></h3>
                    <p style="color:var(--ink-500);font-size:13px;margin:8px 0 0;"><?= e($lap[2]) ?></p>
                </div>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
