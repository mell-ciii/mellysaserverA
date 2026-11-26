<?php
/**
 * config/config.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Satu-satunya tempat mengatur alamat web service Server B.
 * Bila IP Server B berubah, cukup ubah BASE_API di file ini.
 */

// Alamat web service (Server B). Sesuai PRD: http://<IP Server B>/rs_api
define('BASE_API', 'http://10.144.213.140/rs_api');

// Batas waktu (detik) saat memanggil web service
define('API_TIMEOUT', 10);

// Nama aplikasi (dipakai di UI)
define('APP_NAME', 'RSUD Sehat Sentosa');
define('APP_SHORT', 'SIMRS');

/* -----------------------------------------------------------------
 * BASE_URL: alamat dasar folder rs_client, dihitung otomatis dari
 * DocumentRoot. Berguna untuk membuat link/redirect yang tetap benar
 * entah aplikasi dipasang di http://IP/rs_client atau dipindah ke
 * http://IP/rs_api/rs_client (saat masih satu laptop).
 * ----------------------------------------------------------------- */
$docRoot = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/'));
$appRoot = str_replace('\\', '/', dirname(__DIR__)); // folder rs_client
$baseUrl = ($docRoot !== '' && strpos($appRoot, $docRoot) === 0)
    ? substr($appRoot, strlen($docRoot))
    : '';
if ($baseUrl === '') {
    $baseUrl = '/rs_client';
}
define('BASE_URL', $baseUrl);
