<?php
/**
 * =====================================================================
 *  HALAMAN LOGIN MULTI-USER
 *  File : login.php
 *
 *  Alur:
 *   1. Ambil username & password dari form.
 *   2. Cari user di database berdasarkan username.
 *   3. Cocokkan password dengan password_verify().
 *   4. Simpan data user ke $_SESSION lalu arahkan ke dashboard.
 * =====================================================================
 */

require_once __DIR__ . '/helpers/functions.php';

// Sudah login? Tidak perlu login lagi.
if (is_logged_in()) {
    redirect(dashboard_url());
}

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = db()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // ---- Login berhasil -------------------------------------
            session_regenerate_id(true); // cegah session fixation

            $_SESSION['user'] = [
                'id'       => (int) $user['id'],
                'nama'     => $user['nama'],
                'username' => $user['username'],
                'role'     => $user['role'],
            ];
            $_SESSION['login_at'] = time();

            set_flash('success', 'Selamat datang, ' . $user['nama'] . '!');
            redirect(dashboard_url());
        }

        // Username benar tapi password salah, atau username tidak ada.
        $error = 'Username atau password salah.';
    }
}

$flash = get_flash();

// Daftar akun demo yang bisa diklik di halaman login
$akunDemo = [
    ['Admin',   'bi-shield-lock', 'admin',   'admin123',   'text-danger'],
    ['Petugas', 'bi-person-badge', 'petugas', 'petugas123', 'text-primary'],
    ['Pelapor', 'bi-person',       'siswa',   'siswa123',   'text-success'],
];

// Teks berjalan (marquee) bertema layanan pengaduan sekolah
$teksBerjalan = [
    ['bi-megaphone-fill',      'Selamat datang di Sistem Pengaduan Layanan Sekolah'],
    ['bi-chat-dots-fill',      'Sampaikan aspirasi, keluhan, dan masukan Anda'],
    ['bi-hash',                'Setiap laporan mendapat nomor pengaduan otomatis'],
    ['bi-activity',            'Pantau status: Baru, Diproses, Selesai'],
    ['bi-person-check-fill',   'Laporan Anda ditangani langsung oleh petugas sekolah'],
    ['bi-stars',               'Bersama wujudkan sekolah yang lebih baik'],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login &middot; <?= e(APP_SHORT) ?></title>
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/login.css') ?>">
</head>
<body class="login-body">

<!-- ================= Latar belakang animasi ================= -->
<div class="bg-aurora" aria-hidden="true">
    <span class="blob blob-1"></span>
    <span class="blob blob-2"></span>
    <span class="blob blob-3"></span>
    <span class="bg-grid"></span>
</div>

<!-- ================= Tulisan berjalan ================= -->
<div class="ticker" aria-hidden="true">
    <div class="ticker-track">
        <?php for ($ulang = 0; $ulang < 2; $ulang++): ?>
            <?php foreach ($teksBerjalan as [$ikon, $teks]): ?>
                <span class="ticker-item">
                    <i class="bi <?= $ikon ?>"></i> <?= e($teks) ?>
                </span>
            <?php endforeach; ?>
        <?php endfor; ?>
    </div>
</div>

<!-- ================= Konten utama ================= -->
<main class="login-wrap">
    <div class="card login-card">
        <div class="row g-0">

            <!-- ============ Panel kiri: informasi ============ -->
            <div class="col-lg-6 login-side d-none d-lg-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="side-logo"><i class="bi bi-megaphone-fill"></i></div>
                        <div>
                            <div class="fw-bold">Pengaduan Sekolah</div>
                            <div class="small text-white-50">Layanan Aspirasi &amp; Pengaduan</div>
                        </div>
                    </div>

                    <h2 class="fw-bold mb-2">
                        Sampaikan Aspirasi,<br>Wujudkan Sekolah Lebih Baik
                    </h2>
                    <p class="lead-text mb-4">
                        Sistem Pengaduan Layanan Sekolah membantu siswa menyampaikan
                        keluhan secara terstruktur dan memantau tindak lanjutnya.
                    </p>

                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Laporan tercatat dengan nomor pengaduan otomatis</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Pantau status: Baru &rarr; Diproses &rarr; Selesai</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Ditangani langsung oleh petugas sekolah</span>
                    </div>
                </div>

                <div class="small text-white-50 mt-4">
                    &copy; <?= date('Y') ?> <?= e(APP_NAME) ?>
                </div>
            </div>

            <!-- ============ Panel kanan: form login ============ -->
            <div class="col-lg-6 login-form">
                <div class="mb-4 d-lg-none">
                    <div class="d-flex align-items-center gap-2">
                        <div class="brand-logo"><i class="bi bi-megaphone-fill"></i></div>
                        <div class="fw-bold">Pengaduan Sekolah</div>
                    </div>
                </div>

                <h3 class="fw-bold mb-1">Masuk ke Akun</h3>
                <p class="text-muted small sub-text mb-4">
                    Gunakan username dan password yang telah terdaftar.
                </p>

                <?php if ($flash): ?>
                    <div class="alert alert-<?= e($flash['type']) ?> py-2 small">
                        <?= e($flash['message']) ?>
                    </div>
                <?php endif; ?>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger py-2 small">
                        <i class="bi bi-exclamation-triangle me-1"></i><?= e($error) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('login.php') ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="username" name="username"
                                   value="<?= e($username) ?>" placeholder="contoh: siswa"
                                   autocomplete="username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password"
                                   placeholder="Masukkan password" autocomplete="current-password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </form>

                <div class="demo-box p-3 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-semibold text-secondary">
                            <i class="bi bi-info-circle me-1"></i> Akun demo
                        </div>
                        <span class="text-muted" style="font-size:.7rem">klik untuk isi otomatis</span>
                    </div>
                    <div class="row g-2">
                        <?php foreach ($akunDemo as [$label, $ikon, $u, $p, $warna]): ?>
                            <div class="col-4">
                                <button type="button" class="demo-akun"
                                        data-username="<?= e($u) ?>"
                                        data-password="<?= e($p) ?>">
                                    <i class="bi <?= $ikon ?> <?= $warna ?> d-block mb-1"></i>
                                    <span class="fw-semibold d-block"><?= e($label) ?></span>
                                    <span class="text-muted font-monospace" style="font-size:.7rem"><?= e($u) ?></span>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="small text-muted mt-2" id="demo-info" style="font-size:.72rem">
                        <i class="bi bi-hand-index-thumb me-1"></i>
                        Klik salah satu akun di atas, lalu tekan tombol <strong>Login</strong>.
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="login-foot">
        <?= e(APP_NAME) ?> &middot; Versi <?= e(APP_VERSION) ?>
        &middot; Ujian Praktik PHP Native &amp; Bootstrap 5
    </div>
</main>

<script src="<?= asset('vendor/bootstrap.bundle.min.js') ?>"></script>
<script>
    // ===== Isi otomatis username & password dari tombol akun demo =====
    (function () {
        const inputUsername = document.getElementById('username');
        const inputPassword = document.getElementById('password');
        const form          = document.querySelector('form');
        const tombolLogin   = form.querySelector('button[type="submit"]');
        const info          = document.getElementById('demo-info');
        const semuaTombol   = document.querySelectorAll('.demo-akun');

        semuaTombol.forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                inputUsername.value = tombol.dataset.username;
                inputPassword.value = tombol.dataset.password;

                // Tandai kartu yang dipilih
                semuaTombol.forEach(function (t) { t.classList.remove('is-filled'); });
                tombol.classList.add('is-filled');

                // Efek visual pada kolom input
                [inputUsername, inputPassword].forEach(function (input) {
                    input.classList.add('field-filled');
                    setTimeout(function () { input.classList.remove('field-filled'); }, 1200);
                });

                // Pesan bantuan
                info.innerHTML = '<i class="bi bi-check-circle-fill text-success me-1"></i>'
                    + 'Akun <strong>' + tombol.dataset.username + '</strong> terisi. Klik tombol <strong>Login</strong>.';

                // Arahkan fokus ke tombol login agar bisa langsung menekan Enter
                tombolLogin.focus();
            });
        });

        // ===== Efek loading saat form dikirim =====
        form.addEventListener('submit', function () {
            tombolLogin.disabled = true;
            tombolLogin.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>'
                + 'Memproses...';
        });
    })();
</script>
</body>
</html>
