<?php
/**
 * =====================================================================
 *  SIDEBAR / MENU SAMPING
 *  File : includes/sidebar.php
 *  Dipanggil oleh includes/header.php
 * =====================================================================
 */

$user = current_user();
$role = $user['role'] ?? 'pelapor';

/** Daftar menu berdasarkan role: [label, url, icon, path aktif] */
$menu = match ($role) {
    'admin' => [
        ['Dashboard',       'admin/dashboard.php', 'bi-speedometer2',    'admin/dashboard.php'],
        ['Data Pengaduan',  'admin/pengaduan.php', 'bi-chat-left-text',  ['admin/pengaduan.php', 'admin/pengaduan_detail.php']],
        ['Kategori',        'admin/kategori.php',  'bi-tags',            'admin/kategori.php'],
        ['Manajemen Akun',  'admin/users.php',     'bi-people',          ['admin/users.php', 'admin/user_form.php']],
    ],
    'petugas' => [
        ['Dashboard',       'petugas/dashboard.php', 'bi-speedometer2',   'petugas/dashboard.php'],
        ['Pengaduan Masuk', 'petugas/pengaduan.php', 'bi-inbox',          ['petugas/pengaduan.php', 'petugas/pengaduan_detail.php']],
    ],
    default => [
        ['Dashboard',       'pelapor/dashboard.php',        'bi-speedometer2', 'pelapor/dashboard.php'],
        ['Buat Pengaduan',  'pelapor/pengaduan_tambah.php', 'bi-plus-circle',  'pelapor/pengaduan_tambah.php'],
        ['Pengaduan Saya',  'pelapor/pengaduan.php',        'bi-clock-history',['pelapor/pengaduan.php', 'pelapor/pengaduan_detail.php']],
    ],
};
?>
<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
    <div class="offcanvas-header d-lg-none border-bottom border-secondary border-opacity-25">
        <span class="text-white fw-semibold">Menu</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
    </div>

    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="brand-logo"><i class="bi bi-megaphone-fill"></i></div>
        <div>
            <div class="brand-title">Pengaduan<br>Sekolah</div>
            <div class="brand-sub">Layanan Terpadu</div>
        </div>
    </div>

    <div class="sidebar-scroll">
        <div class="nav-label">Menu Utama</div>
        <ul class="nav flex-column">
            <?php foreach ($menu as [$label, $url, $icon, $aktif]): ?>
                <li class="nav-item">
                    <a class="nav-link <?= menu_aktif($aktif) ? 'active' : '' ?>" href="<?= base_url($url) ?>">
                        <span class="nav-ico"><i class="bi <?= $icon ?>"></i></span>
                        <span><?= e($label) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="nav-label">Akun</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('logout.php') ?>"
                   data-confirm="Yakin ingin keluar dari aplikasi?">
                    <span class="nav-ico"><i class="bi bi-box-arrow-right"></i></span>
                    <span>Logout</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-status">
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="status-dot"></span>
                <span class="text-white fw-semibold">Layanan Aktif</span>
            </div>
            <div>Sistem pengaduan berjalan normal.</div>
        </div>
    </div>

    <!-- Profil pengguna -->
    <div class="sidebar-user">
        <div class="avatar-initial avatar-sm"><?= e(inisial($user['nama'] ?? '?')) ?></div>
        <div class="user-meta">
            <div class="user-name"><?= e($user['nama'] ?? '-') ?></div>
            <div class="user-role"><?= e(label_role($role)) ?></div>
        </div>
        <a href="<?= base_url('logout.php') ?>" class="btn-logout"
           data-confirm="Yakin ingin keluar dari aplikasi?" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>
</aside>
