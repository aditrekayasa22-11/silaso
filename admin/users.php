<?php
/**
 * =====================================================================
 *  MANAJEMEN AKUN PENGGUNA (ADMIN)
 *  File : admin/users.php
 *
 *  Fitur: daftar akun, pencarian, filter role, dan hapus akun.
 *  Tambah / ubah akun ada di admin/user_form.php
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['admin']);

$user = current_user();

// ---- Proses hapus akun (POST) ---------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    csrf_verify();

    $idHapus = (int) ($_POST['id'] ?? 0);

    if ($idHapus === (int) $user['id']) {
        set_flash('danger', 'Anda tidak dapat menghapus akun sendiri.');
        redirect('admin/users.php');
    }

    $cariUser = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $cariUser->execute([$idHapus]);
    $target = $cariUser->fetch();

    if (!$target) {
        set_flash('danger', 'Akun tidak ditemukan.');
        redirect('admin/users.php');
    }

    // Jangan sampai admin terakhir terhapus
    if ($target['role'] === 'admin') {
        $jumlahAdmin = (int) db()->query('SELECT COUNT(*) FROM users WHERE role = "admin"')->fetchColumn();
        if ($jumlahAdmin <= 1) {
            set_flash('danger', 'Akun admin terakhir tidak boleh dihapus.');
            redirect('admin/users.php');
        }
    }

    $stmt = db()->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$idHapus]);

    set_flash('success', 'Akun "' . $target['nama'] . '" berhasil dihapus.');
    redirect('admin/users.php');
}

// ---- Filter & pencarian ---------------------------------------------
$cari       = trim((string) ($_GET['cari'] ?? ''));
$role       = (string) ($_GET['role'] ?? '');
$perHalaman = 10;
$halaman    = halaman_sekarang();

$where  = ['1 = 1'];
$params = [];

if ($cari !== '') {
    $where[]         = '(nama LIKE :cari1 OR username LIKE :cari2)';
    $params['cari1'] = '%' . $cari . '%';
    $params['cari2'] = '%' . $cari . '%';
}

if (in_array($role, ['admin', 'petugas', 'pelapor'], true)) {
    $where[]        = 'role = :role';
    $params['role'] = $role;
} else {
    $role = '';
}

$whereSql = 'WHERE ' . implode(' AND ', $where);

$stmt = db()->prepare("SELECT COUNT(*) FROM users $whereSql");
$stmt->execute($params);
$totalData = (int) $stmt->fetchColumn();

$totalHalaman = total_halaman($totalData, $perHalaman);
$halaman      = min($halaman, $totalHalaman);
$offset       = ($halaman - 1) * $perHalaman;

$stmt = db()->prepare(
    "SELECT u.*, (SELECT COUNT(*) FROM complaints c WHERE c.user_id = u.id) AS jumlah_pengaduan
     FROM users u
     $whereSql
     ORDER BY FIELD(u.role, 'admin', 'petugas', 'pelapor'), u.nama ASC
     LIMIT $perHalaman OFFSET $offset"
);
$stmt->execute($params);
$daftar = $stmt->fetchAll();

$pageTitle    = 'Manajemen Akun';
$pageSubtitle = 'Kelola akun admin, petugas, dan pelapor';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="card-title-text">
            <i class="bi bi-people card-ico"></i> Daftar Akun (<?= $totalData ?>)
        </span>
        <a href="<?= base_url('admin/user_form.php') ?>" class="btn btn-sm btn-primary">
            <i class="bi bi-person-plus me-1"></i> Tambah Akun
        </a>
    </div>

    <div class="card-body border-bottom bg-light bg-opacity-50">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Cari</label>
                <input type="text" name="cari" class="form-control form-control-sm"
                       value="<?= e($cari) ?>" placeholder="Nama atau username">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua role</option>
                    <?php foreach (['admin' => 'Admin', 'petugas' => 'Petugas', 'pelapor' => 'Pelapor'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= $role === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-sm btn-primary" type="submit">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a class="btn btn-sm btn-light border" href="<?= base_url('admin/users.php') ?>">Reset</a>
            </div>
        </form>
    </div>

    <?php if (!$daftar): ?>
        <div class="empty-state">
            <div class="es-icon"><i class="bi bi-people"></i></div>
            Tidak ada akun yang cocok.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:56px">#</th>
                        <th>Nama / Username</th>
                        <th>Role</th>
                        <th>Pengaduan</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $i => $row): ?>
                        <?php
                        $badgeRole = match ($row['role']) {
                            'admin'   => 'danger',
                            'petugas' => 'primary',
                            default   => 'success',
                        };
                        ?>
                        <tr>
                            <td class="text-muted"><?= $offset + $i + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-initial avatar-sm tone-<?= ($i % 4) + 1 ?>">
                                        <?= e(inisial($row['nama'])) ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">
                                            <?= e($row['nama']) ?>
                                            <?php if ((int) $row['id'] === (int) $user['id']): ?>
                                                <span class="badge text-bg-light border ms-1">Anda</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="small text-muted font-monospace">@<?= e($row['username']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge text-bg-<?= $badgeRole ?>"><?= e(label_role($row['role'])) ?></span></td>
                            <td class="small text-muted"><?= (int) $row['jumlah_pengaduan'] ?></td>
                            <td class="small text-muted"><?= e(tanggal_indo($row['created_at'], false)) ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-light border"
                                   href="<?= base_url('admin/user_form.php?id=' . (int) $row['id']) ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if ((int) $row['id'] !== (int) $user['id']): ?>
                                    <form method="post" action="<?= base_url('admin/users.php') ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                data-confirm="Hapus akun <?= e($row['nama']) ?>? Semua pengaduannya juga akan terhapus.">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">Menampilkan <?= count($daftar) ?> dari <?= $totalData ?> akun</div>
            <?= pagination($totalData, $perHalaman, $halaman, ['cari' => $cari, 'role' => $role]) ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
