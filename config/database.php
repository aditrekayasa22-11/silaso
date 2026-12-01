<?php
/**
 * =====================================================================
 *  KONEKSI DATABASE (PDO)
 *  File : config/database.php
 * =====================================================================
 */

// --- Sesuaikan dengan pengaturan MySQL / MariaDB Anda -----------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'pengaduan_sekolah');
define('DB_USER', 'root');
define('DB_PASS', '');
// ---------------------------------------------------------------------

/**
 * Mengembalikan objek PDO (dibuat sekali saja / singleton).
 *
 * Contoh pemakaian:
 *   $stmt = db()->query('SELECT * FROM users');
 *   $users = $stmt->fetchAll();
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            exit(
                '<div style="font-family:sans-serif;max-width:600px;margin:60px auto;padding:24px;'
                . 'border:1px solid #f5c2c7;background:#f8d7da;color:#842029;border-radius:8px;">'
                . '<h3 style="margin-top:0">Koneksi database gagal</h3>'
                . '<p>' . htmlspecialchars($e->getMessage()) . '</p>'
                . '<p>Pastikan MySQL/MariaDB sudah berjalan dan database '
                . '<b>' . DB_NAME . '</b> sudah di-import.</p>'
                . '</div>'
            );
        }
    }

    return $pdo;
}
