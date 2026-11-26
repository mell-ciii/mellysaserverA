<?php
/**
 * modules/poliklinik/hapus.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Menghapus poliklinik lewat web service, lalu kembali ke daftar.
 * Hanya admin.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlash('gagal', 'ID poliklinik tidak valid.');
    header('Location: index.php');
    exit;
}

$hasil = apiDelete('/poliklinik/hapus.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

setFlash(!empty($hasil['status']) ? 'sukses' : 'gagal', $hasil['message'] ?? 'Terjadi kesalahan.');

header('Location: index.php');
exit;
