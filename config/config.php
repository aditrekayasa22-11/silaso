<?php
/**
 * =====================================================================
 *  KONFIGURASI UTAMA APLIKASI
 *  File : config/config.php
 * =====================================================================
 */

// Tampilkan error saat pengembangan. Ubah ke 0 saat aplikasi dipakai.
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Zona waktu Indonesia
date_default_timezone_set('Asia/Jakarta');

// ---------------------------------------------------------------------
// Session
// ---------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------------------------------------------------------------------
// Identitas aplikasi
// ---------------------------------------------------------------------
define('APP_NAME', 'Sistem Pengaduan Layanan Sekolah');
define('APP_SHORT', 'Pengaduan Sekolah');
define('APP_VERSION', '1.0.0');

// ---------------------------------------------------------------------
// Deteksi BASE_URL otomatis
//
// Menghasilkan:
//   - "/sistem%20layanan%20sekolah/" bila diakses dari htdocs
//   - "/" bila dijalankan dengan `php -S localhost:8000`
//
// Dengan cara ini aplikasi tetap jalan walau nama foldernya diganti
// atau mengandung spasi.
// ---------------------------------------------------------------------
$rootPath = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
$docRoot  = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? __DIR__ . '/..'));

$basePath = '';
if ($docRoot !== '' && stripos($rootPath, $docRoot) === 0) {
    $basePath = substr($rootPath, strlen($docRoot));
}
$basePath = '/' . trim($basePath, '/');

if ($basePath !== '/') {
    $segmen   = array_map('rawurlencode', explode('/', trim($basePath, '/')));
    $basePath = '/' . implode('/', $segmen);
}

define('BASE_URL', rtrim($basePath, '/') . '/');
unset($rootPath, $docRoot, $basePath, $segmen);
