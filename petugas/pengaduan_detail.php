<?php
/**
 * =====================================================================
 *  DETAIL / TINDAK LANJUT PENGADUAN - PETUGAS
 *  File : petugas/pengaduan_detail.php
 *  (Logika & tampilan ada di includes/pengaduan_detail_page.php)
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['petugas']);

$rolePrefix = 'petugas';

require __DIR__ . '/../includes/pengaduan_detail_page.php';
