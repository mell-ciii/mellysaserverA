<?php
/**
 * helpers/auth.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Fungsi bantu session dan pemeriksaan role (RBAC) di sisi UI.
 * Pemeriksaan utama tetap di Server B, fungsi ini hanya untuk
 * menyembunyikan menu dan memblokir akses URL langsung.
 */

require_once __DIR__ . '/api.php';

// Mulai session lebih awal agar $_SESSION siap dipakai di semua halaman UI
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/**
 * Helper untuk session flash (pesan sukses/gagal antar halaman).
 */
function setFlash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambilFlash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/** Sudah login atau belum */
function sudahLogin()
{
    return !empty($_SESSION['token']);
}

/** Wajib login; bila belum, arahkan ke halaman login */
function wajibLoginUI()
{
    if (!sudahLogin()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

/** Role pengguna saat ini */
function roleSaat()
{
    return $_SESSION['role'] ?? '';
}

function namaSaat()
{
    return $_SESSION['nama_lengkap'] ?? '';
}

function idPenggunaSaat()
{
    return (int) ($_SESSION['id_pengguna'] ?? 0);
}

function tokenSaat()
{
    return $_SESSION['token'] ?? null;
}

/** id_dokter milik akun dokter yang sedang login (0 bila tidak tertaut) */
function idDokterSaat()
{
    return (int) ($_SESSION['id_dokter'] ?? 0);
}

/** id_pasien milik akun pasien yang sedang login (0 bila tidak tertaut) */
function idPasienSaat()
{
    return (int) ($_SESSION['id_pasien'] ?? 0);
}

/** Apakah role saat ini termasuk salah satu yang diberikan */
function bolehRole(...$roles)
{
    return in_array(roleSaat(), $roles, true);
}

/**
 * Wajib login DAN role harus salah satu yang diizinkan.
 * Bila role tidak berhak -> arahkan ke halaman "Akses ditolak".
 */
function hanyaRole(...$roles)
{
    wajibLoginUI();
    if (!bolehRole(...$roles)) {
        header('Location: ' . BASE_URL . '/akses_ditolak.php');
        exit;
    }
}

/** Escape output agar aman dari XSS */
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

/** Ubah status sintaks menjadi badge warna */
function warnaStatus($status)
{
    switch ($status) {
        case 'menunggu':  return 'warning';
        case 'diperiksa': return 'info';
        case 'selesai':   return 'success';
        case 'batal':     return 'danger';
        case 'aktif':     return 'success';
        case 'nonaktif':  return 'secondary';
        default:          return 'secondary';
    }
}

/** Format tanggal Indonesia sederhana: 2026-11-10 -> 10 Nov 2026 */
function tanggalID($tgl)
{
    if (!$tgl) return '-';
    $bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $ts = strtotime($tgl);
    if (!$ts) return '-';
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/**
 * Memilih sumber berkas aset: pakai salinan lokal di assets/vendor bila ada,
 * jika tidak tersedia pakai CDN. Ini yang membuat aplikasi tetap jalan
 * walau komputer tidak terhubung internet (asalkan file lokal sudah disalin).
 */
function asetVendor($namaFile, $cdnUrl)
{
    $lokal = __DIR__ . '/../assets/vendor/' . $namaFile;
    if (file_exists($lokal)) {
        return BASE_URL . '/assets/vendor/' . $namaFile;
    }
    return $cdnUrl;
}

/** Ambil inisial nama untuk avatar (maks 2 huruf) */
function inisial($nama)
{
    $nama = trim((string) $nama);
    if ($nama === '') return '?';
    $bagian = preg_split('/\s+/', $nama);
    $hasil = strtoupper(mb_substr($bagian[0], 0, 1));
    if (count($bagian) > 1) {
        $hasil .= strtoupper(mb_substr(end($bagian), 0, 1));
    }
    return $hasil;
}
