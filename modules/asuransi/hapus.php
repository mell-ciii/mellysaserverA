<?php
/**
 * modules/asuransi/hapus.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Menghapus asuransi lewat web service, lalu kembali ke daftar.
 * Hanya admin. Pesan gagal dari server (mis. masih dipakai pasien)
 * ditampilkan apa adanya.
 */

require_once __DIR__ . '/../../helpers/auth.php';
hanyaRole('admin');

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlash('gagal', 'ID asuransi tidak valid.');
    header('Location: index.php');
    exit;
}

$hasil = apiDelete('/asuransi/hapus.php?id=' . $id, tokenSaat());
tanganiUnauthorized($hasil);

setFlash(!empty($hasil['status']) ? 'sukses' : 'gagal', $hasil['message'] ?? 'Terjadi kesalahan.');

header('Location: index.php');
exit;
