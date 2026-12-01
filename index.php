<?php
/**
 * =====================================================================
 *  HALAMAN PEMBUKA (ROUTER SEDERHANA)
 *  File : index.php
 *
 *  Tugas: mengarahkan pengunjung ke halaman yang tepat.
 *    - belum login  -> login.php
 *    - sudah login  -> dashboard sesuai role
 * =====================================================================
 */

require_once __DIR__ . '/helpers/functions.php';

if (is_logged_in()) {
    redirect(dashboard_url());
}

redirect('login.php');
