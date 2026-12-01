<?php
/**
 * =====================================================================
 *  DAFTAR PENGADUAN - PETUGAS
 *  File : petugas/pengaduan.php
 *  (Logika & tampilan ada di includes/pengaduan_list_page.php)
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['petugas']);

$rolePrefix = 'petugas';

require __DIR__ . '/../includes/pengaduan_list_page.php';
