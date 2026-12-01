<?php
/**
 * =====================================================================
 *  DETAIL / PEMANTAUAN PENGADUAN (PELAPOR)
 *  File : pelapor/pengaduan_detail.php
 *
 *  Hanya menampilkan pengaduan milik user yang sedang login.
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['pelapor']);

$user = current_user();
$id   = (int) ($_GET['id'] ?? 0);

$stmt = db()->prepare(
    'SELECT c.*, k.nama_kategori, u.nama AS nama_pelapor
     FROM complaints c
     JOIN categories k ON k.id = c.category_id
     JOIN users u      ON u.id = c.user_id
     WHERE c.id = ? AND c.user_id = ?
     LIMIT 1'
);
$stmt->execute([$id, $user['id']]);
$pengaduan = $stmt->fetch();

if (!$pengaduan) {
    set_flash('danger', 'Pengaduan tidak ditemukan atau bukan milik Anda.');
    redirect('pelapor/pengaduan.php');
}

// ---- Timeline status ------------------------------------------------
$langkah = ['Baru', 'Diproses', 'Selesai'];
$posisi  = array_search($pengaduan['status'], $langkah, true);
$posisi  = $posisi === false ? 0 : $posisi;

$pageTitle    = 'Detail Pengaduan';
$pageSubtitle = $pengaduan['nomor_pengaduan'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-3 no-print">
    <a href="<?= base_url('pelapor/pengaduan.php') ?>" class="btn btn-sm btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <span class="badge text-bg-light border font-monospace mb-2">
                            <?= e($pengaduan['nomor_pengaduan']) ?>
                        </span>
                        <h4 class="fw-bold mb-1"><?= e($pengaduan['judul']) ?></h4>
                        <div class="text-muted small">
                            <i class="bi bi-tag me-1"></i><?= e($pengaduan['nama_kategori']) ?>
                            &middot;
                            <i class="bi bi-calendar3 me-1"></i><?= e(tanggal_indo($pengaduan['tanggal'])) ?>
                        </div>
                    </div>
                    <div><?= status_badge($pengaduan['status']) ?></div>
                </div>

                <hr>

                <div class="detail-label">Isi Pengaduan</div>
                <div class="text-pre-wrap mb-4"><?= nl2br(e($pengaduan['isi'])) ?></div>

                <div class="detail-label">Tanggapan Petugas</div>
                <?php if (!empty($pengaduan['tanggapan'])): ?>
                    <div class="p-3 rounded-3" style="background:#f0fdf4;border:1px solid #bbf7d0">
                        <div class="text-pre-wrap"><?= nl2br(e($pengaduan['tanggapan'])) ?></div>
                        <div class="small text-muted mt-2">
                            <i class="bi bi-clock me-1"></i>
                            Diperbarui: <?= e(tanggal_indo($pengaduan['updated_at'] ?? $pengaduan['tanggal'])) ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-light border mb-0 small text-muted">
                        <i class="bi bi-hourglass me-1"></i>
                        Belum ada tanggapan dari petugas.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Timeline status -->
        <div class="card mb-4">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-activity card-ico"></i> Progres Penanganan
                </span>
            </div>
            <div class="card-body">
                <ul class="timeline">
                    <li class="text-<?= $posisi >= 0 ? 'success' : 'secondary' ?>">
                        <span class="dot"></span>
                        <div class="fw-semibold text-dark">Pengaduan Diterima</div>
                        <div class="small text-muted">
                            <?= e(tanggal_indo($pengaduan['tanggal'])) ?>
                        </div>
                    </li>
                    <li class="text-<?= $posisi >= 1 ? 'success' : 'secondary' ?>">
                        <span class="dot"></span>
                        <div class="fw-semibold text-dark">Sedang Diproses</div>
                        <div class="small text-muted">
                            <?= $posisi >= 1 ? 'Sedang ditangani petugas' : 'Menunggu ditangani petugas' ?>
                        </div>
                    </li>
                    <li class="text-<?= $posisi >= 2 ? 'success' : 'secondary' ?>">
                        <span class="dot"></span>
                        <div class="fw-semibold text-dark">Selesai</div>
                        <div class="small text-muted">
                            <?= $posisi >= 2 ? 'Pengaduan telah dituntaskan' : 'Belum selesai' ?>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Info pelapor -->
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-person card-ico"></i> Informasi Pelapor
                </span>
            </div>
            <div class="card-body small">
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Nama</span>
                    <span class="fw-semibold"><?= e($pengaduan['nama_pelapor']) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Nomor</span>
                    <span class="font-monospace"><?= e($pengaduan['nomor_pengaduan']) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Status</span>
                    <span><?= status_badge($pengaduan['status']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
