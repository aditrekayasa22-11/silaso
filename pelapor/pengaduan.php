<?php
/**
 * =====================================================================
 *  DAFTAR PENGADUAN MILIK PELAPOR
 *  File : pelapor/pengaduan.php
 *
 *  Pelapor HANYA bisa melihat pengaduan miliknya sendiri
 *  (difilter dengan user_id dari session).
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['pelapor']);

$user       = current_user();
$cari       = trim((string) ($_GET['cari'] ?? ''));
$status     = (string) ($_GET['status'] ?? '');
$perHalaman = 10;
$halaman    = halaman_sekarang();

// ---- Susun kondisi filter -------------------------------------------
$where  = ['c.user_id = :user_id'];
$params = ['user_id' => $user['id']];

if ($cari !== '') {
    $where[]         = '(c.judul LIKE :cari1 OR c.nomor_pengaduan LIKE :cari2)';
    $params['cari1'] = '%' . $cari . '%';
    $params['cari2'] = '%' . $cari . '%';
}

if (in_array($status, ['Baru', 'Diproses', 'Selesai'], true)) {
    $where[]         = 'c.status = :status';
    $params['status'] = $status;
} else {
    $status = '';
}

$whereSql = 'WHERE ' . implode(' AND ', $where);

// ---- Hitung total data ----------------------------------------------
$stmt = db()->prepare("SELECT COUNT(*) FROM complaints c $whereSql");
$stmt->execute($params);
$totalData = (int) $stmt->fetchColumn();

$totalHalaman = total_halaman($totalData, $perHalaman);
$halaman      = min($halaman, $totalHalaman);
$offset       = ($halaman - 1) * $perHalaman;

// ---- Ambil data ------------------------------------------------------
$sql = "SELECT c.*, k.nama_kategori
        FROM complaints c
        JOIN categories k ON k.id = c.category_id
        $whereSql
        ORDER BY c.id DESC
        LIMIT $perHalaman OFFSET $offset";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$daftar = $stmt->fetchAll();

$pageTitle    = 'Pengaduan Saya';
$pageSubtitle = 'Riwayat dan status pengaduan yang Anda kirim';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="card-title-text">
            <i class="bi bi-clock-history card-ico"></i> Riwayat Pengaduan
        </span>
        <a href="<?= base_url('pelapor/pengaduan_tambah.php') ?>" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Buat Pengaduan
        </a>
    </div>

    <!-- Filter -->
    <div class="card-body border-bottom bg-light bg-opacity-50">
        <form method="get" action="<?= base_url('pelapor/pengaduan.php') ?>" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Cari</label>
                <input type="text" name="cari" class="form-control form-control-sm"
                       value="<?= e($cari) ?>" placeholder="Nomor atau judul pengaduan">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    <?php foreach (['Baru', 'Diproses', 'Selesai'] as $s): ?>
                        <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-sm btn-primary" type="submit">
                    <i class="bi bi-search me-1"></i> Terapkan
                </button>
                <a class="btn btn-sm btn-light border" href="<?= base_url('pelapor/pengaduan.php') ?>">Reset</a>
            </div>
        </form>
    </div>

    <?php if (!$daftar): ?>
        <div class="empty-state">
            <div class="es-icon"><i class="bi bi-inbox"></i></div>
            <?= $cari !== '' || $status !== ''
                ? 'Tidak ada pengaduan yang cocok dengan filter.'
                : 'Belum ada pengaduan. Klik "Buat Pengaduan" untuk memulai.' ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:56px">#</th>
                        <th>Nomor / Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $i => $row): ?>
                        <tr>
                            <td class="text-muted"><?= $offset + $i + 1 ?></td>
                            <td>
                                <div class="font-monospace small text-muted"><?= e($row['nomor_pengaduan']) ?></div>
                                <div class="fw-semibold"><?= e(potong($row['judul'], 48)) ?></div>
                            </td>
                            <td>
                                <span class="chip">
                                    <i class="bi bi-tag-fill"></i> <?= e($row['nama_kategori']) ?>
                                </span>
                            </td>
                            <td class="text-muted small text-nowrap"><?= e(tanggal_indo($row['tanggal'])) ?></td>
                            <td><?= status_badge($row['status']) ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-light border"
                                   href="<?= base_url('pelapor/pengaduan_detail.php?id=' . (int) $row['id']) ?>">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">
                Menampilkan <?= count($daftar) ?> dari <?= $totalData ?> pengaduan
            </div>
            <?= pagination($totalData, $perHalaman, $halaman, ['cari' => $cari, 'status' => $status]) ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
