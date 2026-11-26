<?php
/**
 * helpers/api.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Fungsi terpusat untuk memanggil web service Server B memakai cURL.
 * Semua halaman klien memakai fungsi ini (tidak menulis cURL berulang).
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Memanggil web service dan mengembalikan array respons.
 * Selalu menambahkan kunci `_http` berisi kode status HTTP.
 *
 * @param string $method GET|POST|PUT|DELETE
 * @param string $path   contoh: /poliklinik/index.php
 * @param array|null $data body (JSON) untuk POST/PUT/DELETE
 * @param string|null $token token Bearer
 * @return array
 */
function apiRequest($method, $path, $data = null, $token = null)
{
    $method = strtoupper($method);
    $url    = BASE_API . $path;

    $ch = curl_init($url);

    $headers = ['Content-Type: application/json'];
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_CONNECTTIMEOUT => API_TIMEOUT,
        CURLOPT_TIMEOUT        => API_TIMEOUT,
    ]);

    if ($data !== null && in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'], true)) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $respons = curl_exec($ch);

    // --- Server B tidak dapat dihubungi ---
    if ($respons === false) {
        $error = curl_error($ch);
        curl_close($ch);
        return [
            'status'  => false,
            'message' => 'Server layanan tidak dapat dihubungi. Periksa koneksi ke Server B. (' . $error . ')',
            'data'    => null,
            '_http'   => 0,
        ];
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $json = json_decode($respons, true);
    if (!is_array($json)) {
        return [
            'status'  => false,
            'message' => 'Respons tidak valid dari server layanan.',
            'data'    => null,
            '_http'   => $httpCode,
        ];
    }

    $json['_http'] = $httpCode;
    return $json;
}

function apiGet($path, $token = null)
{
    return apiRequest('GET', $path, null, $token);
}

function apiPost($path, $data = null, $token = null)
{
    return apiRequest('POST', $path, $data, $token);
}

function apiPut($path, $data = null, $token = null)
{
    return apiRequest('PUT', $path, $data, $token);
}

function apiDelete($path, $token = null)
{
    return apiRequest('DELETE', $path, null, $token);
}

/**
 * Menangani respons 401 (token ditolak/kedaluwarsa):
 * hancurkan session lalu arahkan ke halaman login.
 */
function tanganiUnauthorized($hasil)
{
    if (isset($hasil['_http']) && (int) $hasil['_http'] === 401) {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        header('Location: ' . BASE_URL . '/login.php?pesan=' . urlencode('Sesi Anda berakhir. Silakan login kembali.'));
        exit;
    }
}
