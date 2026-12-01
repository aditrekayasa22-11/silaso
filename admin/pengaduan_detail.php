<?php
/**
 * =====================================================================
 *  DETAIL / TINDAK LANJUT PENGADUAN - ADMIN
 *  File : admin/pengaduan_detail.php
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['admin']);

$rolePrefix = 'admin';

require __DIR__ . '/../includes/pengaduan_detail_page.php';
