<?php
/**
 * modules/pengguna/hapus.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Menghapus pengguna lewat web service, lalu kembali ke daftar.
 * Hanya admin. Server menolak menghapus akun sendiri dengan pesan
 * jelas yang ditampilkan apa adanya.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlash('gagal', 'ID pengguna tidak valid.');
    header('Location: index.php');
    exit;
}

$hasil = apiDelete('/pengguna/hapus.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

setFlash(!empty($hasil['status']) ? 'sukses' : 'gagal', $hasil['message'] ?? 'Terjadi kesalahan.');

header('Location: index.php');
exit;
