<?php
/**
 * =====================================================================
 *  FORM TAMBAH / UBAH AKUN PENGGUNA (ADMIN)
 *  File : admin/user_form.php
 *
 *  ?id=...  -> mode ubah
 *  tanpa id -> mode tambah
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['admin']);

$loginUser = current_user();
$id        = (int) ($_GET['id'] ?? 0);
$modeUbah  = $id > 0;

$data = [
    'nama'     => '',
    'username' => '',
    'role'     => 'pelapor',
];

if ($modeUbah) {
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $userEdit = $stmt->fetch();

    if (!$userEdit) {
        set_flash('danger', 'Akun tidak ditemukan.');
        redirect('admin/users.php');
    }

    $data = [
        'nama'     => $userEdit['nama'],
        'username' => $userEdit['username'],
        'role'     => $userEdit['role'],
    ];
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $data['nama']     = trim((string) ($_POST['nama'] ?? ''));
    $data['username'] = trim((string) ($_POST['username'] ?? ''));
    $data['role']     = (string) ($_POST['role'] ?? 'pelapor');
    $password         = (string) ($_POST['password'] ?? '');
    $password2        = (string) ($_POST['password2'] ?? '');

    // ---- Validasi ----------------------------------------------------
    if ($data['nama'] === '') {
        $errors['nama'] = 'Nama lengkap wajib diisi.';
    }

    if ($data['username'] === '') {
        $errors['username'] = 'Username wajib diisi.';
    } elseif (!preg_match('/^[a-zA-Z0-9._]{3,50}$/', $data['username'])) {
        $errors['username'] = 'Username 3-50 karakter, hanya huruf, angka, titik, dan garis bawah.';
    } else {
        // Cek username unik
        $sql  = 'SELECT COUNT(*) FROM users WHERE username = ?' . ($modeUbah ? ' AND id <> ?' : '');
        $stmt = db()->prepare($sql);
        $stmt->execute($modeUbah ? [$data['username'], $id] : [$data['username']]);
        if ((int) $stmt->fetchColumn() > 0) {
            $errors['username'] = 'Username sudah dipakai akun lain.';
        }
    }

    if (!in_array($data['role'], ['admin', 'petugas', 'pelapor'], true)) {
        $errors['role'] = 'Role tidak valid.';
    }

    // Password: wajib saat tambah, opsional saat ubah
    if (!$modeUbah && $password === '') {
        $errors['password'] = 'Password wajib diisi.';
    }
    if ($password !== '' && mb_strlen($password) < 6) {
        $errors['password'] = 'Password minimal 6 karakter.';
    }
    if ($password !== $password2) {
        $errors['password2'] = 'Konfirmasi password tidak sama.';
    }

    // Cegah admin terakhir kehilangan hak akses
    if ($modeUbah && $userEdit['role'] === 'admin' && $data['role'] !== 'admin') {
        $jumlahAdmin = (int) db()->query('SELECT COUNT(*) FROM users WHERE role = "admin"')->fetchColumn();
        if ($jumlahAdmin <= 1) {
            $errors['role'] = 'Tidak bisa mengubah role admin terakhir.';
        }
    }

    // ---- Simpan ------------------------------------------------------
    if (!$errors) {
        if ($modeUbah) {
            if ($password !== '') {
                $stmt = db()->prepare(
                    'UPDATE users SET nama = ?, username = ?, role = ?, password = ? WHERE id = ?'
                );
                $stmt->execute([
                    $data['nama'],
                    $data['username'],
                    $data['role'],
                    password_hash($password, PASSWORD_DEFAULT),
                    $id,
                ]);
            } else {
                $stmt = db()->prepare('UPDATE users SET nama = ?, username = ?, role = ? WHERE id = ?');
                $stmt->execute([$data['nama'], $data['username'], $data['role'], $id]);
            }

            // Jika mengubah akun sendiri, perbarui session
            if ($id === (int) $loginUser['id']) {
                $_SESSION['user']['nama']     = $data['nama'];
                $_SESSION['user']['username'] = $data['username'];
                $_SESSION['user']['role']     = $data['role'];
            }

            set_flash('success', 'Akun berhasil diperbarui.');
        } else {
            $stmt = db()->prepare(
                'INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([
                $data['nama'],
                $data['username'],
                password_hash($password, PASSWORD_DEFAULT),
                $data['role'],
            ]);

            set_flash('success', 'Akun baru berhasil ditambahkan.');
        }

        redirect('admin/users.php');
    }
}

$pageTitle    = $modeUbah ? 'Ubah Akun' : 'Tambah Akun';
$pageSubtitle = $modeUbah ? 'Perbarui data akun pengguna' : 'Buat akun pengguna baru';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-3">
    <a href="<?= base_url('admin/users.php') ?>" class="btn btn-sm btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar akun
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-person-<?= $modeUbah ? 'gear' : 'plus' ?> card-ico"></i>
                    <?= $modeUbah ? 'Form Ubah Akun' : 'Form Tambah Akun' ?>
                </span>
            </div>
            <div class="card-body">

                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <div class="fw-semibold mb-1">
                            <i class="bi bi-exclamation-triangle me-1"></i> Periksa kembali isian Anda:
                        </div>
                        <ul class="mb-0 ps-3 small">
                            <?php foreach ($errors as $pesan): ?>
                                <li><?= e($pesan) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post"
                      action="<?= base_url('admin/user_form.php' . ($modeUbah ? '?id=' . $id : '')) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="nama" name="nama"
                               value="<?= e($data['nama']) ?>" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">
                            Username <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">@</span>
                            <input type="text" class="form-control" id="username" name="username"
                                   value="<?= e($data['username']) ?>" maxlength="50" required>
                        </div>
                        <div class="form-text">Digunakan untuk login. Minimal 3 karakter, tanpa spasi.</div>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">
                            Role / Hak Akses <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="pelapor" <?= $data['role'] === 'pelapor' ? 'selected' : '' ?>>
                                Pelapor (siswa/masyarakat)
                            </option>
                            <option value="petugas" <?= $data['role'] === 'petugas' ? 'selected' : '' ?>>
                                Petugas (memproses pengaduan)
                            </option>
                            <option value="admin" <?= $data['role'] === 'admin' ? 'selected' : '' ?>>
                                Admin (kelola seluruh sistem)
                            </option>
                        </select>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold">
                                Password <?= $modeUbah ? '' : '<span class="text-danger">*</span>' ?>
                            </label>
                            <input type="password" class="form-control" id="password" name="password"
                                   autocomplete="new-password"
                                   placeholder="<?= $modeUbah ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter' ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password2" class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="password2" name="password2"
                                   autocomplete="new-password" placeholder="Ulangi password">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-2">
                        <button type="submit" class="btn btn-primary px-3">
                            <i class="bi bi-save me-1"></i> <?= $modeUbah ? 'Simpan Perubahan' : 'Simpan Akun' ?>
                        </button>
                        <a href="<?= base_url('admin/users.php') ?>" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-shield-lock card-ico"></i> Penjelasan Role
                </span>
            </div>
            <div class="card-body small">
                <div class="mb-3">
                    <span class="badge text-bg-success mb-1">Pelapor</span>
                    <div class="text-muted">Membuat pengaduan dan memantau status pengaduannya sendiri.</div>
                </div>
                <div class="mb-3">
                    <span class="badge text-bg-primary mb-1">Petugas</span>
                    <div class="text-muted">Melihat semua pengaduan, mengubah status, dan memberi tanggapan.</div>
                </div>
                <div>
                    <span class="badge text-bg-danger mb-1">Admin</span>
                    <div class="text-muted">Semua hak petugas ditambah pengelolaan akun pengguna dan kategori.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
