<?php
/**
 * dashboard.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Halaman utama setelah login. Menampilkan kartu statistik, grafik
 * kunjungan per poliklinik, dan daftar kunjungan terbaru.
 * Isi disesuaikan dengan role pengguna (RBAC).
 */

require_once __DIR__ . '/helpers/auth.php';
wajibLoginUI();

$halaman       = 'Dashboard';
$halaman_aktif = 'dashboard';

// --- Ambil statistik dari web service ---
$hasilStat = apiGet('/laporan/statistik_dashboard.php', tokenSaat());
tanganiUnauthorized($hasilStat);
$stat = (!empty($hasilStat['status']) && is_array($hasilStat['data'])) ? $hasilStat['data'] : [];
$statGagal = empty($hasilStat['status']) ? ($hasilStat['message'] ?? '') : '';

// --- Ambil kunjungan terbaru (maks 5) ---
$hasilKunj = apiGet('/kunjungan/index.php', tokenSaat());
$kunjungan = (!empty($hasilKunj['status']) && is_array($hasilKunj['data'])) ? array_slice($hasilKunj['data'], 0, 5) : [];

$role = roleSaat();

// --- Kartu statistik yang ditampilkan berbeda per role ---
$kartuPerRole = [
    'admin'  => [
        ['total_pasien',      'Total Pasien',        'pasien',     'hijau'],
        ['total_dokter',      'Total Dokter',        'dokter',     'biru'],
        ['total_poliklinik',  'Total Poliklinik',    'poliklinik', 'emas'],
        ['kunjungan_hari_ini','Kunjungan Hari Ini',  'kunjungan',  'hijau'],
    ],
    'dokter' => [
        ['total_pasien_ditangani', 'Pasien Ditangani',   'pasien',    'hijau'],
        ['total_kunjungan',        'Total Kunjungan',    'kunjungan', 'biru'],
        ['kunjungan_hari_ini',     'Kunjungan Hari Ini', 'jam',       'emas'],
        ['kunjungan_menunggu',     'Menunggu Diperiksa', 'aktivitas', 'merah'],
    ],
    'pasien' => [
        ['total_kunjungan',    'Total Kunjungan Saya',  'kunjungan', 'hijau'],
        ['kunjungan_hari_ini', 'Kunjungan Hari Ini',    'jam',       'biru'],
        ['kunjungan_selesai',  'Kunjungan Selesai',     'cek',       'emas'],
        ['kunjungan_menunggu', 'Menunggu',              'aktivitas', 'merah'],
    ],
];
$kartu = $kartuPerRole[$role] ?? $kartuPerRole['pasien'];

// Data grafik
$grafik = (isset($stat['chart_kunjungan_per_poli']) && is_array($stat['chart_kunjungan_per_poli']))
    ? $stat['chart_kunjungan_per_poli'] : [];
// Catatan: memakai closure biasa (bukan arrow function fn() =>) agar
// tetap kompatibel dengan PHP versi lama (di bawah 7.4).
$labelGrafik = array_map(function ($r) { return $r['nama_poli'] ?? '-'; }, $grafik);
$nilaiGrafik = array_map(function ($r) { return (int) ($r['jumlah'] ?? 0); }, $grafik);

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-head">
    <div class="teks">
        <h2>Halo, <?= e(namaSaat()) ?>! 👋</h2>
        <p>Berikut ringkasan aktivitas rumah sakit sesuai hak akses Anda.</p>
    </div>
    <div class="aksi">
        <?php if (bolehRole('admin', 'pasien')): ?>
            <a href="<?= e(BASE_URL) ?>/modules/kunjungan/index.php" class="btn-rs btn-rs-utama"><?= ikon('kunjungan', 18) ?> Kelola Kunjungan</a>
        <?php else: ?>
            <a href="<?= e(BASE_URL) ?>/modules/kunjungan/index.php" class="btn-rs btn-rs-utama"><?= ikon('kunjungan', 18) ?> Antrean Saya</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($statGagal !== ''): ?>
    <div class="alert-rs gagal no-print">
        <span class="ic"><?= ikon('peringatan', 20) ?></span>
        <span><?= e($statGagal) ?></span>
    </div>
<?php endif; ?>

<!-- Kartu statistik -->
<div class="grid-stat">
    <?php foreach ($kartu as $k): ?>
        <?php $nilai = $stat[$k[0]] ?? 0; ?>
        <div class="stat <?= e($k[3]) ?>">
            <div class="ikon"><?= ikon($k[2], 24) ?></div>
            <div>
                <div class="angka"><?= e($nilai) ?></div>
                <div class="label"><?= e($k[1]) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div style="display:grid;grid-template-columns:1.15fr .85fr;gap:18px;" class="dash-grid">

    <!-- Grafik kunjungan per poliklinik -->
    <div class="rs-card garis-emas">
        <div class="kepala">
            <div class="ikon" style="width:38px;height:38px;border-radius:11px;display:grid;place-items:center;background:var(--brand-100);color:var(--brand-600);"><?= ikon('laporan', 20) ?></div>
            <div>
                <h3>Kunjungan per Poliklinik</h3>
                <div class="sub">Jumlah kunjungan pada tiap poli</div>
            </div>
        </div>
        <div class="badan">
            <?php if (empty($grafik)): ?>
                <div class="kosong"><div class="ikon-bulat"><?= ikon('laporan', 30) ?></div>Belum ada data kunjungan.</div>
            <?php else: ?>
                <div class="chart-box"><canvas id="grafikPoli"></canvas></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kunjungan terbaru -->
    <div class="rs-card">
        <div class="kepala">
            <div class="ikon" style="width:38px;height:38px;border-radius:11px;display:grid;place-items:center;background:var(--gold-100);color:var(--gold-600);"><?= ikon('jam', 20) ?></div>
            <div>
                <h3>Kunjungan Terbaru</h3>
                <div class="sub">5 aktivitas terakhir</div>
            </div>
        </div>
        <div class="badan" style="padding:10px 0;">
            <?php if (empty($kunjungan)): ?>
                <div class="kosong" style="padding:30px;"><div class="ikon-bulat"><?= ikon('kunjungan', 28) ?></div>Belum ada kunjungan.</div>
            <?php else: ?>
                <div class="tabel-bungkus">
                    <table class="rs-table">
                        <thead><tr><th>Pasien</th><th>Poli</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php foreach ($kunjungan as $k): ?>
                            <tr>
                                <td>
                                    <strong><?= e($k['nama_pasien'] ?? '-') ?></strong><br>
                                    <small style="color:var(--ink-500);"><?= e(tanggalID($k['tanggal_kunjungan'] ?? '')) ?></small>
                                </td>
                                <td><?= e($k['nama_poli'] ?? '-') ?></td>
                                <td><span class="badge-rs <?= e(warnaStatus($k['status'] ?? '')) ?>"><?= e($k['status'] ?? '-') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
@media (max-width: 900px) { .dash-grid { grid-template-columns: 1fr !important; } }
</style>

<script>
// Grafik batang kunjungan per poliklinik memakai Chart.js
document.addEventListener('DOMContentLoaded', function () {
    var el = document.getElementById('grafikPoli');
    if (!el || typeof Chart === 'undefined') return;
    new Chart(el, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labelGrafik) ?>,
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: <?= json_encode($nilaiGrafik) ?>,
                backgroundColor: 'rgba(18,133,122,.85)',
                hoverBackgroundColor: 'rgba(201,162,39,.9)',
                borderRadius: 8,
                maxBarThickness: 46
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef2f0' } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
