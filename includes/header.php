<?php
/**
 * includes/header.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Kerangka atas halaman: <head>, sidebar, dan topbar.
 * Halaman yang memakai header ini otomatis wajib login.
 *
 * Variabel yang bisa diisi sebelum include:
 *   $halaman        -> judul halaman (string)
 *   $halaman_aktif  -> id menu yang aktif (untuk sorotan sidebar)
 *   $crumb          -> teks kecil di bawah judul (opsional)
 */

require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/icons.php';

// Semua halaman ber-header wajib login
wajibLoginUI();

$halaman       = $halaman ?? 'Dashboard';
$halaman_aktif = $halaman_aktif ?? '';
$crumb         = $crumb ?? '';

// Sumber aset: lokal bila ada, jika tidak pakai CDN
$urlBsCss = asetVendor('bootstrap.min.css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
$urlBsJs  = asetVendor('bootstrap.bundle.min.js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($halaman) ?> &middot; <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="<?= e($urlBsCss) ?>">
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
</head>
<body>
<div class="app">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="app-main">
        <header class="topbar">
            <button class="btn-toggle" type="button" aria-label="Buka menu"><?= ikon('menu', 22) ?></button>
            <div>
                <div class="judul-halaman"><?= e($halaman) ?></div>
                <?php if ($crumb !== ''): ?>
                    <div class="crumb"><?= $crumb ?></div>
                <?php endif; ?>
            </div>

            <div class="user-chip">
                <div class="avatar"><?= e(inisial(namaSaat())) ?></div>
                <div class="meta">
                    <div class="nm"><?= e(namaSaat()) ?></div>
                    <div class="rl"><?= e(roleSaat()) ?></div>
                </div>
            </div>

            <a href="<?= e(BASE_URL) ?>/logout.php" class="btn-keluar" title="Keluar dari akun" data-konfirmasi="Yakin ingin keluar?">
                <?= ikon('logout', 18) ?><span>Keluar</span>
            </a>
        </header>

        <main class="content">
            <?php
            // Tampilkan pesan flash (sukses/gagal) bila ada
            $flash = ambilFlash();
            if ($flash):
                $tipeKelas = $flash['tipe'] === 'sukses' ? 'sukses' : ($flash['tipe'] === 'info' ? 'info' : 'gagal');
                $ikonAlert = $flash['tipe'] === 'sukses' ? 'cek' : ($flash['tipe'] === 'info' ? 'info' : 'peringatan');
            ?>
                <div class="alert-rs <?= $tipeKelas ?> no-print">
                    <span class="ic"><?= ikon($ikonAlert, 20) ?></span>
                    <span><?= e($flash['pesan']) ?></span>
                    <button class="tutup" type="button" aria-label="Tutup"><?= ikon('tutup', 16) ?></button>
                </div>
            <?php endif; ?>
