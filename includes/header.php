<?php
/**
 * =====================================================================
 *  HEADER / LAYOUT ATAS
 *  File : includes/header.php
 *
 *  Variabel opsional yang bisa di-set sebelum include:
 *    $pageTitle    : judul halaman (string)
 *    $pageSubtitle : deskripsi singkat halaman (string)
 * =====================================================================
 */

$pageTitle    = $pageTitle    ?? 'Dashboard';
$pageSubtitle = $pageSubtitle ?? '';
$flash        = get_flash();

$userLogin = current_user();
$roleLogin = $userLogin['role'] ?? 'pelapor';

// ---- Notifikasi singkat sesuai role ---------------------------------
if ($roleLogin === 'admin' || $roleLogin === 'petugas') {
    $notifCount = (int) db()->query('SELECT COUNT(*) FROM complaints WHERE status = "Baru"')->fetchColumn();
    $notifUrl   = base_url($roleLogin . '/pengaduan.php?status=Baru');
    $notifText  = 'pengaduan baru menunggu tindak lanjut';
} else {
    $stmtNotif = db()->prepare('SELECT COUNT(*) FROM complaints WHERE user_id = ? AND status <> "Baru"');
    $stmtNotif->execute([$userLogin['id'] ?? 0]);
    $notifCount = (int) $stmtNotif->fetchColumn();
    $notifUrl   = base_url('pelapor/pengaduan.php');
    $notifText  = 'pengaduan Anda sedang diproses atau selesai';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> &middot; <?= e(APP_SHORT) ?></title>

    <!-- Bootstrap 5 & Bootstrap Icons (tersimpan lokal, bisa offline) -->
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="app-body">

<div class="d-flex min-vh-100">
    <?php require __DIR__ . '/sidebar.php'; ?>

    <div class="app-main">
        <header class="topbar">
            <div class="d-flex align-items-center justify-content-between gap-3">

                <!-- Kiri: judul halaman -->
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button class="btn btn-light border d-lg-none" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#sidebar"
                            aria-controls="sidebar" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </button>

                    <div class="min-w-0">
                        <nav class="page-crumb" aria-label="breadcrumb">
                            <a href="<?= base_url(dashboard_url()) ?>">
                                <i class="bi bi-house-door-fill"></i> Beranda
                            </a>
                            <i class="bi bi-chevron-right crumb-sep"></i>
                            <span class="crumb-current"><?= e($pageTitle) ?></span>
                        </nav>
                        <h1 class="page-title text-truncate"><?= e($pageTitle) ?></h1>
                        <?php if ($pageSubtitle !== ''): ?>
                            <p class="page-subtitle text-truncate"><?= e($pageSubtitle) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kanan: tanggal, notifikasi, profil -->
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <div class="topbar-chip d-none d-xl-flex">
                        <i class="bi bi-calendar3"></i>
                        <span><?= e(hari_indo()) ?></span>
                    </div>

                    <!-- Notifikasi -->
                    <div class="dropdown">
                        <button class="btn-icon" type="button" data-bs-toggle="dropdown"
                                data-bs-auto-close="outside" aria-label="Notifikasi">
                            <i class="bi bi-bell"></i>
                            <?php if ($notifCount > 0): ?>
                                <span class="badge-dot"><?= $notifCount > 9 ? '9+' : $notifCount ?></span>
                            <?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm p-0" style="min-width:290px">
                            <li class="px-3 pt-3 pb-1 d-flex justify-content-between align-items-center">
                                <span class="fw-bold small">Notifikasi</span>
                                <span class="badge text-bg-light border"><?= $notifCount ?> baru</span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex gap-2 py-2 px-3" href="<?= e($notifUrl) ?>">
                                    <i class="bi bi-inbox-fill text-primary fs-5"></i>
                                    <span class="small lh-sm">
                                        <strong><?= $notifCount ?> <?= e($notifText) ?></strong><br>
                                        <span class="text-muted">Klik untuk melihat daftarnya</span>
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Profil -->
                    <div class="dropdown">
                        <button class="user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="avatar-initial avatar-sm tone-2"><?= e(inisial($userLogin['nama'] ?? '?')) ?></div>
                            <span class="user-meta d-none d-md-block">
                                <span class="user-name d-block"><?= e($userLogin['nama'] ?? '-') ?></span>
                                <span class="user-role d-block"><?= e(label_role($roleLogin)) ?></span>
                            </span>
                            <i class="bi bi-chevron-down chev"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li class="px-3 py-2 small text-muted">
                                Login sebagai <strong><?= e($userLogin['username'] ?? '-') ?></strong>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= base_url('logout.php') ?>"
                                   data-confirm="Yakin ingin keluar dari aplikasi?">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <main class="app-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-info-circle me-1"></i>
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>
