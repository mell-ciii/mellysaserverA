<?php
/**
 * logout.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Memanggil endpoint logout di Server B (menghapus token),
 * lalu menghancurkan session dan kembali ke halaman login.
 */

require_once __DIR__ . '/helpers/auth.php';

// Beri tahu Server B untuk menghapus token
if (sudahLogin()) {
    apiPost('/auth/logout.php', null, tokenSaat());
}

// Hancurkan session di sisi klien
$_SESSION = [];
if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}

header('Location: ' . BASE_URL . '/login.php?pesan=' . urlencode('Anda telah logout. Terima kasih.'));
exit;
