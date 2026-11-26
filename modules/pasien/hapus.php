<?php
/**
 * modules/pasien/hapus.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Menghapus pasien lewat web service, lalu kembali ke daftar.
 * Hanya admin. Pesan sukses dari server menyebut jumlah kunjungan
 * yang ikut terhapus dan ditampilkan apa adanya.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlash('gagal', 'ID pasien tidak valid.');
    header('Location: index.php');
    exit;
}

$hasil = apiDelete('/pasien/hapus.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

setFlash(!empty($hasil['status']) ? 'sukses' : 'gagal', $hasil['message'] ?? 'Terjadi kesalahan.');

header('Location: index.php');
exit;
