<?php
/**
 * =====================================================================
 *  DASHBOARD ADMIN
 *  File : admin/dashboard.php
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['admin']);

$user = current_user();

$stat = db()->query(
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(status = "Baru"), 0)     AS baru,
            COALESCE(SUM(status = "Diproses"), 0) AS diproses,
            COALESCE(SUM(status = "Selesai"), 0)  AS selesai
     FROM complaints'
)->fetch();

$jumlahUser = db()->query(
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(role = "admin"), 0)   AS admin,
            COALESCE(SUM(role = "petugas"), 0) AS petugas,
            COALESCE(SUM(role = "pelapor"), 0) AS pelapor
     FROM users'
)->fetch();

$jumlahKategori = (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();

$terbaru = db()->query(
    'SELECT c.*, k.nama_kategori, u.nama AS nama_pelapor
     FROM complaints c
     JOIN categories k ON k.id = c.category_id
     JOIN users u      ON u.id = c.user_id
     ORDER BY c.id DESC
     LIMIT 5'
)->fetchAll();

$pageTitle    = 'Dashboard Admin';
$pageSubtitle = 'Ringkasan seluruh aktivitas sistem';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- ================= Banner sambutan ================= -->
<div class="hero hero-admin mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="hero-badge"><i class="bi bi-shield-check"></i> Panel Administrator</span>
            <h2 class="hero-title">Halo, <?= e($user['nama']) ?> 👋</h2>
            <p class="hero-sub">
                Kelola akun pengguna, kategori, dan proses pengaduan sekolah
                dari satu tempat yang terpadu.
            </p>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="<?= base_url('admin/users.php') ?>" class="btn btn-hero">
                    <i class="bi bi-people me-1"></i> Kelola Akun
                </a>
                <a href="<?= base_url('admin/pengaduan.php') ?>" class="btn btn-hero-outline">
                    <i class="bi bi-inbox me-1"></i> Data Pengaduan
                </a>
            </div>
        </div>
        <div class="hero-icon d-none d-md-grid"><i class="bi bi-shield-lock"></i></div>
    </div>
</div>

<!-- ================= Statistik ================= -->
<div class="row g-3 mb-4">
    <?php
    $kartu = [
        ['Total Pengaduan', $stat['total'],         'bi-collection',   'primary',   'rgba(37,99,235,.12)',  (int) $stat['diproses'] . ' diproses'],
        ['Pengguna',        $jumlahUser['total'],   'bi-people',       'info',      'rgba(14,165,233,.14)', $jumlahUser['pelapor'] . ' pelapor'],
        ['Petugas',         $jumlahUser['petugas'], 'bi-person-badge', 'warning',   'rgba(245,158,11,.16)', 'Siap menangani'],
        ['Kategori',        $jumlahKategori,        'bi-tags',         'success',   'rgba(34,197,94,.16)',  'Kategori aktif'],
    ];
    foreach ($kartu as [$label, $nilai, $ikon, $warna, $bg, $trend]):
    ?>
        <div class="col-6 col-xl-3">
            <div class="stat-card text-<?= $warna ?>">
                <div class="stat-icon" style="background:<?= $bg ?>">
                    <i class="bi <?= $ikon ?>"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="stat-value"><?= (int) $nilai ?></div>
                    <div class="stat-label"><?= e($label) ?></div>
                    <div class="stat-hint"><?= e($trend) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- ================= Aksi cepat ================= -->
<div class="row g-3 mb-4">
    <?php
    $aksi = [
        ['Kelola Akun Pengguna', 'Tambah, ubah, atau hapus akun', 'bi-people-fill', 'admin/users.php', '#e8f1ff', 'text-primary'],
        ['Kategori Pengaduan',   'Atur kategori laporan',          'bi-tags-fill',   'admin/kategori.php', '#e6faf5', 'text-success'],
        ['Proses Pengaduan',     'Tindak lanjuti laporan masuk',   'bi-inbox-fill',  'admin/pengaduan.php', '#fff4e5', 'text-warning'],
    ];
    foreach ($aksi as [$judul, $sub, $ikon, $url, $bg, $warna]):
    ?>
        <div class="col-md-4">
            <a href="<?= base_url($url) ?>" class="quick-action">
                <span class="qa-icon" style="background:<?= $bg ?>">
                    <i class="bi <?= $ikon ?> <?= $warna ?>"></i>
                </span>
                <span>
                    <span class="qa-title d-block"><?= e($judul) ?></span>
                    <span class="qa-sub d-block"><?= e($sub) ?></span>
                </span>
                <i class="bi bi-arrow-right qa-arrow"></i>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- ================= Konten utama ================= -->
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-clock-history card-ico"></i> Pengaduan Terbaru
                </span>
                <a href="<?= base_url('admin/pengaduan.php') ?>" class="btn btn-sm btn-outline-primary">
                    Lihat semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <?php if (!$terbaru): ?>
                <div class="empty-state">
                    <div class="es-icon"><i class="bi bi-inbox"></i></div>
                    Belum ada pengaduan masuk.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Judul</th>
                                <th>Pelapor</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($terbaru as $i => $row): ?>
                                <tr>
                                    <td class="font-monospace small text-muted"><?= e($row['nomor_pengaduan']) ?></td>
                                    <td>
                                        <a class="cell-title text-decoration-none d-block"
                                           href="<?= base_url('admin/pengaduan_detail.php?id=' . (int) $row['id']) ?>">
                                            <?= e(potong($row['judul'], 40)) ?>
                                        </a>
                                        <span class="chip mt-1">
                                            <i class="bi bi-tag-fill"></i> <?= e($row['nama_kategori']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-initial avatar-sm tone-<?= ($i % 4) + 1 ?>">
                                                <?= e(inisial($row['nama_pelapor'])) ?>
                                            </div>
                                            <span class="small text-nowrap"><?= e($row['nama_pelapor']) ?></span>
                                        </div>
                                    </td>
                                    <td><?= status_badge($row['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-xl-4">
        <!-- Status pengaduan -->
        <div class="card mb-4">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-pie-chart card-ico"></i> Status Pengaduan
                </span>
            </div>
            <div class="card-body">
                <?php
                $total = max(1, (int) $stat['total']);
                $rincian = [
                    ['Baru', $stat['baru'], 'info', 'bg-info'],
                    ['Diproses', $stat['diproses'], 'warning', 'bg-warning'],
                    ['Selesai', $stat['selesai'], 'success', 'bg-success'],
                ];
                foreach ($rincian as [$label, $nilai, $warna, $bgBar]):
                    $persen = round(((int) $nilai / $total) * 100);
                ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold text-secondary"><?= $label ?></span>
                            <span class="fw-bold"><?= (int) $nilai ?> <span class="text-muted fw-normal">(<?= $persen ?>%)</span></span>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar <?= $bgBar ?>" style="width:<?= $persen ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Komposisi pengguna -->
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-people card-ico"></i> Komposisi Pengguna
                </span>
            </div>
            <div class="card-body">
                <?php
                $komposisi = [
                    ['Admin', $jumlahUser['admin'], 'bi-shield-check', 'text-danger', 'danger'],
                    ['Petugas', $jumlahUser['petugas'], 'bi-person-badge', 'text-primary', 'primary'],
                    ['Pelapor', $jumlahUser['pelapor'], 'bi-person', 'text-success', 'success'],
                ];
                $totalUser = max(1, (int) $jumlahUser['total']);
                foreach ($komposisi as [$label, $nilai, $ikon, $warna, $bgBar]):
                ?>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="stat-icon" style="width:34px;height:34px;font-size:.9rem;border-radius:10px;background:#f4f9fd">
                            <i class="bi <?= $ikon ?> <?= $warna ?>"></i>
                        </span>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted"><?= $label ?></span>
                                <span class="fw-semibold"><?= (int) $nilai ?> akun</span>
                            </div>
                            <div class="progress" style="height:6px">
                                <div class="progress-bar bg-<?= $bgBar ?>"
                                     style="width:<?= round(((int) $nilai / $totalUser) * 100) ?>%"></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <a href="<?= base_url('admin/users.php') ?>" class="btn btn-sm btn-light border w-100 mt-1">
                    <i class="bi bi-gear me-1"></i> Kelola akun pengguna
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
