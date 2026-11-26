<?php
/**
 * modules/dokter/hapus.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Menghapus dokter lewat web service, lalu kembali ke daftar.
 * Hanya admin. Pesan gagal dari server (mis. masih memiliki
 * kunjungan) ditampilkan apa adanya.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlash('gagal', 'ID dokter tidak valid.');
    header('Location: index.php');
    exit;
}

$hasil = apiDelete('/dokter/hapus.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

setFlash(!empty($hasil['status']) ? 'sukses' : 'gagal', $hasil['message'] ?? 'Terjadi kesalahan.');

header('Location: index.php');
exit;
