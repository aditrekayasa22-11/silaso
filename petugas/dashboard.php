<?php
/**
 * =====================================================================
 *  DASHBOARD PETUGAS
 *  File : petugas/dashboard.php
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['petugas']);

$user = current_user();

$stat = db()->query(
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(status = "Baru"), 0)     AS baru,
            COALESCE(SUM(status = "Diproses"), 0) AS diproses,
            COALESCE(SUM(status = "Selesai"), 0)  AS selesai
     FROM complaints'
)->fetch();

$perlu = db()->query(
    'SELECT c.*, k.nama_kategori, u.nama AS nama_pelapor
     FROM complaints c
     JOIN categories k ON k.id = c.category_id
     JOIN users u      ON u.id = c.user_id
     WHERE c.status IN ("Baru", "Diproses")
     ORDER BY FIELD(c.status, "Baru", "Diproses"), c.id ASC
     LIMIT 6'
)->fetchAll();

$persenSelesai = (int) $stat['total'] > 0
    ? round(((int) $stat['selesai'] / (int) $stat['total']) * 100)
    : 0;

$pageTitle    = 'Dashboard Petugas';
$pageSubtitle = 'Pantau dan tindak lanjuti pengaduan masuk';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- ================= Banner sambutan ================= -->
<div class="hero hero-petugas mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="hero-badge"><i class="bi bi-headset"></i> Ruang Petugas</span>
            <h2 class="hero-title">Selamat bertugas, <?= e($user['nama']) ?>!</h2>
            <p class="hero-sub">
                Ada <strong><?= (int) $stat['baru'] ?></strong> pengaduan baru dan
                <strong><?= (int) $stat['diproses'] ?></strong> pengaduan sedang diproses.
                Berikan tanggapan terbaik untuk warga sekolah.
            </p>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="<?= base_url('petugas/pengaduan.php?status=Baru') ?>" class="btn btn-hero">
                    <i class="bi bi-inbox me-1"></i> Tangani Pengaduan Baru
                </a>
                <a href="<?= base_url('petugas/pengaduan.php') ?>" class="btn btn-hero-outline">
                    <i class="bi bi-list-check me-1"></i> Semua Pengaduan
                </a>
            </div>
        </div>
        <div class="hero-icon d-none d-md-grid"><i class="bi bi-clipboard-check"></i></div>
    </div>
</div>

<!-- ================= Statistik ================= -->
<div class="row g-3 mb-4">
    <?php
    $kartu = [
        ['Total Pengaduan', $stat['total'],    'bi-collection',      'primary',   'rgba(37,99,235,.12)',  'Semua laporan'],
        ['Baru',            $stat['baru'],     'bi-envelope-paper-fill', 'info', 'rgba(6,182,212,.16)', 'Perlu ditangani'],
        ['Diproses',        $stat['diproses'], 'bi-hourglass-split', 'warning',   'rgba(245,158,11,.16)', 'Sedang berjalan'],
        ['Selesai',         $stat['selesai'],  'bi-check2-circle',   'success',   'rgba(34,197,94,.16)',  $persenSelesai . '% tuntas'],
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
    <div class="col-md-6">
        <a href="<?= base_url('petugas/pengaduan.php?status=Baru') ?>" class="quick-action">
            <span class="qa-icon" style="background:#fff4e5">
                <i class="bi bi-stars text-warning"></i>
            </span>
            <span>
                <span class="qa-title d-block">Pengaduan Baru</span>
                <span class="qa-sub d-block"><?= (int) $stat['baru'] ?> laporan belum ditangani</span>
            </span>
            <i class="bi bi-arrow-right qa-arrow"></i>
        </a>
    </div>
    <div class="col-md-6">
        <a href="<?= base_url('petugas/pengaduan.php?status=Diproses') ?>" class="quick-action">
            <span class="qa-icon" style="background:#e8f1ff">
                <i class="bi bi-hourglass-split text-primary"></i>
            </span>
            <span>
                <span class="qa-title d-block">Sedang Diproses</span>
                <span class="qa-sub d-block"><?= (int) $stat['diproses'] ?> laporan dalam penanganan</span>
            </span>
            <i class="bi bi-arrow-right qa-arrow"></i>
        </a>
    </div>
</div>

<!-- ================= Konten utama ================= -->
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-exclamation-circle card-ico"></i> Perlu Ditindaklanjuti
                </span>
                <a href="<?= base_url('petugas/pengaduan.php') ?>" class="btn btn-sm btn-outline-primary">
                    Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <?php if (!$perlu): ?>
                <div class="empty-state">
                    <div class="es-icon"><i class="bi bi-emoji-smile"></i></div>
                    Tidak ada pengaduan yang menunggu. Kerja bagus!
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
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($perlu as $i => $row): ?>
                                <tr>
                                    <td class="font-monospace small text-muted"><?= e($row['nomor_pengaduan']) ?></td>
                                    <td>
                                        <div class="cell-title"><?= e(potong($row['judul'], 38)) ?></div>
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
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-primary"
                                           href="<?= base_url('petugas/pengaduan_detail.php?id=' . (int) $row['id']) ?>">
                                            Tangani
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-xl-4">
        <!-- Progres penanganan -->
        <div class="card mb-4">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-bar-chart-line card-ico"></i> Progres Penanganan
                </span>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-end justify-content-between mb-2">
                    <div>
                        <div class="stat-value"><?= $persenSelesai ?>%</div>
                        <div class="stat-label">Pengaduan selesai</div>
                    </div>
                    <span class="badge text-bg-success"><?= (int) $stat['selesai'] ?> tuntas</span>
                </div>
                <div class="progress mb-3" style="height:10px">
                    <div class="progress-bar bg-success" style="width:<?= $persenSelesai ?>%"></div>
                </div>

                <?php
                $rincian = [
                    ['Belum ditangani', $stat['baru'], 'bg-info'],
                    ['Sedang diproses', $stat['diproses'], 'bg-warning'],
                ];
                $total = max(1, (int) $stat['total']);
                foreach ($rincian as [$label, $nilai, $bgBar]):
                ?>
                    <div class="d-flex justify-content-between small py-1">
                        <span class="text-muted d-flex align-items-center gap-2">
                            <span class="d-inline-block rounded-circle <?= $bgBar ?>" style="width:8px;height:8px"></span>
                            <?= $label ?>
                        </span>
                        <span class="fw-semibold"><?= (int) $nilai ?> (<?= round(((int) $nilai / $total) * 100) ?>%)</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Panduan singkat -->
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-lightbulb card-ico"></i> Panduan Singkat
                </span>
            </div>
            <div class="card-body small text-muted">
                <ol class="ps-3 mb-0">
                    <li class="mb-2">Buka pengaduan berstatus <strong>Baru</strong>.</li>
                    <li class="mb-2">Ubah status menjadi <strong>Diproses</strong> saat mulai ditangani.</li>
                    <li class="mb-2">Tulis tanggapan yang jelas untuk pelapor.</li>
                    <li>Tandai <strong>Selesai</strong> setelah masalah tuntas.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
