<?php
/**
 * =====================================================================
 *  HALAMAN DAFTAR PENGADUAN (DIPAKAI PETUGAS & ADMIN)
 *  File : includes/pengaduan_list_page.php
 *
 *  Variabel yang harus disiapkan sebelum include:
 *    $rolePrefix : 'petugas' atau 'admin' (untuk membentuk URL)
 * =====================================================================
 */

$rolePrefix = $rolePrefix ?? 'petugas';
$user       = current_user();

$cari       = trim((string) ($_GET['cari'] ?? ''));
$status     = (string) ($_GET['status'] ?? '');
$kategoriId = (int) ($_GET['kategori'] ?? 0);
$perHalaman = 10;
$halaman    = halaman_sekarang();

// ---- Statistik global -----------------------------------------------
$stat = db()->query(
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(status = "Baru"), 0)     AS baru,
            COALESCE(SUM(status = "Diproses"), 0) AS diproses,
            COALESCE(SUM(status = "Selesai"), 0)  AS selesai
     FROM complaints'
)->fetch();

// ---- Filter ----------------------------------------------------------
$where  = ['1 = 1'];
$params = [];

if ($cari !== '') {
    $where[]         = '(c.judul LIKE :cari1 OR c.nomor_pengaduan LIKE :cari2 OR u.nama LIKE :cari3)';
    $params['cari1'] = '%' . $cari . '%';
    $params['cari2'] = '%' . $cari . '%';
    $params['cari3'] = '%' . $cari . '%';
}

if (in_array($status, ['Baru', 'Diproses', 'Selesai'], true)) {
    $where[]          = 'c.status = :status';
    $params['status'] = $status;
} else {
    $status = '';
}

if ($kategoriId > 0) {
    $where[]            = 'c.category_id = :kategori';
    $params['kategori'] = $kategoriId;
} else {
    $kategoriId = 0;
}

$whereSql = 'WHERE ' . implode(' AND ', $where);

$kategoriList = db()->query('SELECT * FROM categories ORDER BY nama_kategori')->fetchAll();

// ---- Hitung & ambil data --------------------------------------------
$stmt = db()->prepare(
    "SELECT COUNT(*)
     FROM complaints c
     JOIN users u ON u.id = c.user_id
     $whereSql"
);
$stmt->execute($params);
$totalData = (int) $stmt->fetchColumn();

$totalHalaman = total_halaman($totalData, $perHalaman);
$halaman      = min($halaman, $totalHalaman);
$offset       = ($halaman - 1) * $perHalaman;

$sql = "SELECT c.*, k.nama_kategori, u.nama AS nama_pelapor
        FROM complaints c
        JOIN categories k ON k.id = c.category_id
        JOIN users u      ON u.id = c.user_id
        $whereSql
        ORDER BY FIELD(c.status, 'Baru', 'Diproses', 'Selesai'), c.id DESC
        LIMIT $perHalaman OFFSET $offset";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$daftar = $stmt->fetchAll();

$pageTitle    = 'Data Pengaduan';
$pageSubtitle = 'Kelola dan tindak lanjuti pengaduan masuk';
require __DIR__ . '/header.php';
?>

<!-- Statistik -->
<div class="row g-3 mb-4">
    <?php
    $kartu = [
        ['Total',    $stat['total'],    'bi-collection',      'primary',   'rgba(37,99,235,.12)'],
        ['Baru',     $stat['baru'],     'bi-envelope-paper-fill', 'info',  'rgba(6,182,212,.16)'],
        ['Diproses', $stat['diproses'], 'bi-hourglass-split', 'warning',   'rgba(245,158,11,.16)'],
        ['Selesai',  $stat['selesai'],  'bi-check2-circle',   'success',   'rgba(34,197,94,.16)'],
    ];
    foreach ($kartu as [$label, $nilai, $ikon, $warna, $bg]):
    ?>
        <div class="col-6 col-xl-3">
            <div class="stat-card text-<?= $warna ?>">
                <div class="stat-icon" style="background:<?= $bg ?>">
                    <i class="bi <?= $ikon ?>"></i>
                </div>
                <div>
                    <div class="stat-value"><?= (int) $nilai ?></div>
                    <div class="stat-label"><?= e($label) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title-text">
            <i class="bi bi-inbox card-ico"></i> Daftar Pengaduan
        </span>
        <span class="badge text-bg-light border"><?= $totalData ?> data</span>
    </div>

    <!-- Filter -->
    <div class="card-body border-bottom bg-light bg-opacity-50">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Cari</label>
                <input type="text" name="cari" class="form-control form-control-sm"
                       value="<?= e($cari) ?>" placeholder="Nomor, judul, atau nama pelapor">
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
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Kategori</label>
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua kategori</option>
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= (int) $k['id'] ?>" <?= $kategoriId === (int) $k['id'] ? 'selected' : '' ?>>
                            <?= e($k['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-sm btn-primary" type="submit">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
                <a class="btn btn-sm btn-light border" href="<?= base_url($rolePrefix . '/pengaduan.php') ?>">Reset</a>
            </div>
        </form>
    </div>

    <?php if (!$daftar): ?>
        <div class="empty-state">
            <div class="es-icon"><i class="bi bi-inbox"></i></div>
            Tidak ada pengaduan yang sesuai.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:56px">#</th>
                        <th>Nomor / Judul</th>
                        <th>Pelapor</th>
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
                                <div class="fw-semibold"><?= e(potong($row['judul'], 40)) ?></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-initial avatar-sm tone-<?= ($i % 4) + 1 ?>">
                                        <?= e(inisial($row['nama_pelapor'])) ?>
                                    </div>
                                    <span class="small text-nowrap"><?= e($row['nama_pelapor']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="chip">
                                    <i class="bi bi-tag-fill"></i> <?= e($row['nama_kategori']) ?>
                                </span>
                            </td>
                            <td class="text-muted small text-nowrap"><?= e(tanggal_indo($row['tanggal'])) ?></td>
                            <td><?= status_badge($row['status']) ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary text-nowrap"
                                   href="<?= base_url($rolePrefix . '/pengaduan_detail.php?id=' . (int) $row['id']) ?>">
                                    <i class="bi bi-gear me-1"></i> Tangani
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
            <?= pagination($totalData, $perHalaman, $halaman, [
                'cari'     => $cari,
                'status'   => $status,
                'kategori' => $kategoriId ?: '',
            ]) ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/footer.php'; ?>
