<?php
/**
 * index.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Landing page: profil singkat rumah sakit, daftar poliklinik, daftar
 * dokter (diambil dari web service), dan tombol Login.
 * Halaman ini bisa dibuka tanpa login.
 */

require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/includes/icons.php';

// --- Ambil data dari web service (tanpa token) ---
$hasilPoli = apiGet('/poliklinik/index.php');
$hasilDok  = apiGet('/dokter/index.php');

$poliklinik = (!empty($hasilPoli['status']) && is_array($hasilPoli['data'])) ? $hasilPoli['data'] : [];
$daftarDokter = (!empty($hasilDok['status']) && is_array($hasilDok['data'])) ? $hasilDok['data'] : [];

// --- Data cadangan (dipakai bila Server B belum siap / belum login) ---
if (empty($poliklinik)) {
    $poliklinik = [
        ['nama_poli' => 'Poli Umum',           'lokasi' => 'Lantai 1, Gedung A', 'keterangan' => 'Pelayanan kesehatan umum dan rujukan awal'],
        ['nama_poli' => 'Poli Gigi',           'lokasi' => 'Lantai 2, Gedung A', 'keterangan' => 'Perawatan dan kesehatan gigi serta mulut'],
        ['nama_poli' => 'Poli Anak',           'lokasi' => 'Lantai 1, Gedung B', 'keterangan' => 'Pelayanan kesehatan bayi dan anak'],
        ['nama_poli' => 'Poli Penyakit Dalam', 'lokasi' => 'Lantai 3, Gedung B', 'keterangan' => 'Pelayanan penyakit dalam dewasa'],
    ];
}
if (empty($daftarDokter)) {
    $daftarDokter = [
        ['nama_dokter' => 'dr. Budi Santoso', 'spesialisasi' => 'Spesialis Penyakit Dalam', 'nama_poli' => 'Poli Penyakit Dalam'],
        ['nama_dokter' => 'dr. Siti Aminah',  'spesialisasi' => 'Dokter Gigi',              'nama_poli' => 'Poli Gigi'],
        ['nama_dokter' => 'dr. Andi Wijaya',  'spesialisasi' => 'Spesialis Anak',           'nama_poli' => 'Poli Anak'],
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(APP_NAME) ?> &middot; Pelayanan Kesehatan Terpercaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="landing-nav">
    <div class="brand">
        <div class="logo"><?= ikon('jantung', 22) ?></div>
        <div>
            <div class="nama"><?= e(APP_NAME) ?></div>
            <div class="sub"><?= e(APP_SHORT) ?></div>
        </div>
    </div>
    <div class="nav-link-rs">
        <a href="#layanan">Poliklinik</a>
        <a href="#dokter">Dokter</a>
        <a href="#tentang">Tentang</a>
        <?php if (sudahLogin()): ?>
            <a href="<?= e(BASE_URL) ?>/dashboard.php" class="btn-rs btn-rs-emas">Buka Dashboard</a>
        <?php else: ?>
            <a href="<?= e(BASE_URL) ?>/login.php" class="btn-rs btn-rs-emas">Login</a>
        <?php endif; ?>
    </div>
</nav>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="glow a"></div>
    <div class="glow b"></div>
    <div class="hero-inner">
        <div>
            <span class="tag"><?= ikon('aktivitas', 15) ?> Sistem Informasi Rumah Sakit Terintegrasi</span>
            <h1>Pelayanan Kesehatan<br><span class="emas">Modern</span> dan Terpercaya</h1>
            <p class="lead">
                Kami menghadirkan layanan rumah sakit yang cepat, ramah, dan didukung sistem
                informasi terpadu. Daftar kunjungan, pantau riwayat, dan kelola data kesehatan
                dalam satu platform yang mudah digunakan.
            </p>
            <div class="hero-aksi">
                <a href="<?= e(BASE_URL) ?>/login.php" class="btn-rs btn-rs-emas"><?= ikon('logout', 18) ?> Mulai Login</a>
                <a href="#layanan" class="btn-rs btn-rs-outline" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.25);color:#fff;">Lihat Layanan</a>
            </div>
            <div class="hero-stat">
                <div class="s"><div class="angka"><?= count($poliklinik) ?>+</div><div class="label">POLIKLINIK</div></div>
                <div class="s"><div class="angka"><?= count($daftarDokter) ?>+</div><div class="label">DOKTER</div></div>
                <div class="s"><div class="angka">24/7</div><div class="label">LAYANAN</div></div>
            </div>
        </div>

        <div class="kartu-visual">
            <div class="baris">
                <div class="ikon"><?= ikon('kunjungan', 20) ?></div>
                <div><div class="t">Pendaftaran Kunjungan</div><div class="d">Daftar poli & dokter pilihan Anda</div></div>
            </div>
            <div class="baris">
                <div class="ikon"><?= ikon('pasien', 20) ?></div>
                <div><div class="t">Rekam Medis Pasien</div><div class="d">Riwayat pemeriksaan tersimpan rapi</div></div>
            </div>
            <div class="baris">
                <div class="ikon"><?= ikon('asuransi', 20) ?></div>
                <div><div class="t">Kerja Sama Asuransi</div><div class="d">BPJS, Prudential, Mandiri Inhealth</div></div>
            </div>
            <div class="baris">
                <div class="ikon"><?= ikon('laporan', 20) ?></div>
                <div><div class="t">Laporan & Statistik</div><div class="d">Ringkasan data secara real-time</div></div>
            </div>
        </div>
    </div>
</section>

<!-- ================= LAYANAN / POLIKLINIK ================= -->
<section class="seksi" id="layanan">
    <div class="seksi-inner">
        <div class="kepala-seksi">
            <div class="tag-kecil">Layanan Kami</div>
            <h2>Poliklinik Tersedia</h2>
            <p>Pilih poliklinik sesuai kebutuhan kesehatan Anda.</p>
        </div>
        <div class="grid-kartu">
            <?php foreach ($poliklinik as $poli): ?>
                <div class="kartu-poli">
                    <div class="ikon"><?= ikon('poliklinik', 24) ?></div>
                    <h3><?= e($poli['nama_poli'] ?? '-') ?></h3>
                    <div class="lokasi"><?= ikon('info', 14) ?> <?= e($poli['lokasi'] ?? '-') ?></div>
                    <p><?= e($poli['keterangan'] ?? 'Pelayanan kesehatan untuk masyarakat.') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= DOKTER ================= -->
<section class="seksi" id="dokter" style="background:#eef4f1;">
    <div class="seksi-inner">
        <div class="kepala-seksi">
            <div class="tag-kecil">Tim Medis</div>
            <h2>Dokter Profesional</h2>
            <p>Ditangani oleh tenaga medis berpengalaman di bidangnya.</p>
        </div>
        <div class="grid-kartu">
            <?php foreach ($daftarDokter as $dok): ?>
                <div class="kartu-dokter">
                    <div class="foto"><?= e(inisial($dok['nama_dokter'] ?? 'D')) ?></div>
                    <h3><?= e($dok['nama_dokter'] ?? '-') ?></h3>
                    <div class="spes"><?= e($dok['spesialisasi'] ?? 'Dokter Umum') ?></div>
                    <div class="poli"><?= ikon('poliklinik', 14) ?> <?= e($dok['nama_poli'] ?? '-') ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= TENTANG ================= -->
<section class="seksi" id="tentang">
    <div class="seksi-inner">
        <div class="rs-card garis-emas">
            <div class="badan" style="display:grid;grid-template-columns:1.3fr 1fr;gap:34px;align-items:center;">
                <div>
                    <div class="tag-kecil" style="font-size:12px;letter-spacing:2.5px;text-transform:uppercase;color:var(--gold-600);font-weight:800;">Tentang Kami</div>
                    <h2 style="font-size:26px;margin:10px 0 12px;">Sistem Informasi Rumah Sakit Berbasis SOA</h2>
                    <p style="color:var(--ink-500);">
                        Aplikasi ini dibangun dengan arsitektur <strong>Service-Oriented Architecture</strong>:
                        antarmuka pengguna (Server A) dan layanan data (Server B) dipisahkan, sehingga
                        setiap modul dapat dikembangkan dan diuji secara mandiri. Seluruh pertukaran data
                        dilakukan melalui web service JSON yang aman menggunakan token.
                    </p>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px;">
                        <span class="badge-rs gold">RBAC Admin / Dokter / Pasien</span>
                        <span class="badge-rs info">Web Service JSON</span>
                        <span class="badge-rs success">Prepared Statement</span>
                    </div>
                </div>
                <div style="display:grid;gap:14px;">
                    <div class="stat hijau">
                        <div class="ikon"><?= ikon('pasien', 22) ?></div>
                        <div><div class="angka">Aman</div><div class="label">Data pasien terlindungi</div></div>
                    </div>
                    <div class="stat emas">
                        <div class="ikon"><?= ikon('aktivitas', 22) ?></div>
                        <div><div class="angka">Cepat</div><div class="label">Akses layanan real-time</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="landing-footer">
    <div class="isi">
        <div>
            <div style="color:#fff;font-weight:800;font-size:15px;margin-bottom:6px;"><?= e(APP_NAME) ?></div>
            <div>Jalan Kesehatan No. 1, Bandung &middot; Telp (022) 1234567</div>
        </div>
        <div style="text-align:right;">
            <div>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?></div>
            <div>Sistem Informasi Rumah Sakit Berbasis SOA</div>
        </div>
    </div>
</footer>

</body>
</html>
