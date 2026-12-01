<?php
/**
 * =====================================================================
 *  DAFTAR PENGADUAN - ADMIN
 *  File : admin/pengaduan.php
 *  Admin juga bertugas memproses pengaduan.
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['admin']);

$rolePrefix = 'admin';

require __DIR__ . '/../includes/pengaduan_list_page.php';
