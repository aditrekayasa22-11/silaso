<?php
/**
 * =====================================================================
 *  LOGOUT
 *  File : logout.php
 *
 *  Menghapus seluruh data session lalu kembali ke halaman login.
 * =====================================================================
 */

require_once __DIR__ . '/helpers/functions.php';

// Kosongkan data session
$_SESSION = [];

// Hapus cookie session di browser
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

// Mulai session baru hanya untuk menampilkan pesan sukses logout
session_start();
set_flash('success', 'Anda berhasil logout.');

redirect('login.php');
