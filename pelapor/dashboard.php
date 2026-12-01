<?php
/**
 * =====================================================================
 *  DASHBOARD PELAPOR
 *  File : pelapor/dashboard.php
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['pelapor']);

$user = current_user();

// ---- Statistik pengaduan milik sendiri -------------------------------
$stmt = db()->prepare(
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(status = "Baru"), 0)     AS baru,
            COALESCE(SUM(status = "Diproses"), 0) AS diproses,
            COALESCE(SUM(status = "Selesai"), 0)  AS selesai
     FROM complaints
     WHERE user_id = ?'
);
$stmt->execute([$user['id']]);
$stat = $stmt->fetch();

// ---- 5 pengaduan terakhir --------------------------------------------
$stmt = db()->prepare(
    'SELECT c.*, k.nama_kategori
     FROM complaints c
     JOIN categories k ON k.id = c.category_id
     WHERE c.user_id = ?
     ORDER BY c.id DESC
     LIMIT 5'
);
$stmt->execute([$user['id']]);
$terbaru = $stmt->fetchAll();

$pageTitle    = 'Dashboard';
$pageSubtitle = 'Ringkasan pengaduan yang Anda kirim';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- ================= Banner sambutan ================= -->
<div class="hero hero-pelapor mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="hero-badge"><i class="bi bi-chat-heart"></i> Ruang Pelapor</span>
            <h2 class="hero-title">Halo, <?= e($user['nama']) ?> 👋</h2>
            <p class="hero-sub">
                Punya keluhan atau masukan tentang layanan sekolah? Sampaikan di sini —
                setiap laporan tercatat dan akan ditindaklanjuti oleh petugas.
            </p>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="<?= base_url('pelapor/pengaduan_tambah.php') ?>" class="btn btn-hero">
                    <i class="bi bi-plus-circle me-1"></i> Buat Pengaduan
                </a>
                <a href="<?= base_url('pelapor/pengaduan.php') ?>" class="btn btn-hero-outline">
                    <i class="bi bi-clock-history me-1"></i> Riwayat Saya
                </a>
            </div>
        </div>
        <div class="hero-icon d-none d-md-grid"><i class="bi bi-megaphone"></i></div>
    </div>
</div>

<!-- ================= Statistik ================= -->
<div class="row g-3 mb-4">
    <?php
    $kartu = [
        ['Total Pengaduan', $stat['total'],    'bi-collection',      'primary',   'rgba(37,99,235,.12)',   'Laporan Anda'],
        ['Baru',            $stat['baru'],     'bi-envelope-paper-fill', 'info',  'rgba(6,182,212,.16)',   'Menunggu petugas'],
        ['Diproses',        $stat['diproses'], 'bi-hourglass-split', 'warning',   'rgba(245,158,11,.16)',  'Sedang ditangani'],
        ['Selesai',         $stat['selesai'],  'bi-check2-circle',   'success',   'rgba(34,197,94,.16)',   'Sudah tuntas'],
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
        <a href="<?= base_url('pelapor/pengaduan_tambah.php') ?>" class="quick-action">
            <span class="qa-icon" style="background:#e6faf5">
                <i class="bi bi-plus-circle-fill text-success"></i>
            </span>
            <span>
                <span class="qa-title d-block">Buat Pengaduan Baru</span>
                <span class="qa-sub d-block">Laporkan masalah atau sampaikan masukan</span>
            </span>
            <i class="bi bi-arrow-right qa-arrow"></i>
        </a>
    </div>
    <div class="col-md-6">
        <a href="<?= base_url('pelapor/pengaduan.php') ?>" class="quick-action">
            <span class="qa-icon" style="background:#e8f1ff">
                <i class="bi bi-clock-history text-primary"></i>
            </span>
            <span>
                <span class="qa-title d-block">Pantau Riwayat Pengaduan</span>
                <span class="qa-sub d-block">Lihat status &amp; tanggapan petugas</span>
            </span>
            <i class="bi bi-arrow-right qa-arrow"></i>
        </a>
    </div>
</div>

<!-- ================= Konten utama ================= -->
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-clock-history card-ico"></i> Pengaduan Terbaru
                </span>
                <a href="<?= base_url('pelapor/pengaduan.php') ?>" class="btn btn-sm btn-outline-primary">
                    Lihat semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <?php if (!$terbaru): ?>
                <div class="empty-state">
                    <div class="es-icon"><i class="bi bi-inbox"></i></div>
                    Belum ada pengaduan.<br>
                    Yuk buat pengaduan pertama Anda.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Judul</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($terbaru as $row): ?>
                                <tr>
                                    <td class="font-monospace small text-muted"><?= e($row['nomor_pengaduan']) ?></td>
                                    <td>
                                        <div class="cell-title"><?= e(potong($row['judul'], 42)) ?></div>
                                        <span class="chip mt-1">
                                            <i class="bi bi-tag-fill"></i> <?= e($row['nama_kategori']) ?>
                                        </span>
                                    </td>
                                    <td class="small text-muted text-nowrap"><?= e(tanggal_indo($row['tanggal'], false)) ?></td>
                                    <td><?= status_badge($row['status']) ?></td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-light border"
                                           href="<?= base_url('pelapor/pengaduan_detail.php?id=' . (int) $row['id']) ?>">
                                            Detail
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
        <!-- Alur pengaduan -->
        <div class="card mb-4">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-signpost-split card-ico"></i> Alur Pengaduan
                </span>
            </div>
            <div class="card-body">
                <ul class="timeline">
                    <li class="text-primary">
                        <span class="dot"></span>
                        <div class="fw-semibold text-dark small">Kirim Pengaduan</div>
                        <div class="text-muted" style="font-size:.75rem">
                            Nomor &amp; tanggal dibuat otomatis
                        </div>
                    </li>
                    <li class="text-warning">
                        <span class="dot"></span>
                        <div class="fw-semibold text-dark small">Diverifikasi Petugas</div>
                        <div class="text-muted" style="font-size:.75rem">
                            Status berubah menjadi Diproses
                        </div>
                    </li>
                    <li class="text-success">
                        <span class="dot"></span>
                        <div class="fw-semibold text-dark small">Selesai</div>
                        <div class="text-muted" style="font-size:.75rem">
                            Tanggapan petugas bisa Anda baca
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Tips -->
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-lightbulb card-ico"></i> Tips Melapor
                </span>
            </div>
            <div class="card-body small text-muted">
                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-check2-circle text-success mt-1"></i>
                    <span>Pilih kategori yang paling sesuai.</span>
                </div>
                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-check2-circle text-success mt-1"></i>
                    <span>Sebutkan lokasi dan waktu kejadian.</span>
                </div>
                <div class="d-flex gap-2">
                    <i class="bi bi-check2-circle text-success mt-1"></i>
                    <span>Gunakan bahasa yang sopan dan jelas.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
