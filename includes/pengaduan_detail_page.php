<?php
/**
 * =====================================================================
 *  HALAMAN DETAIL & TINDAK LANJUT PENGADUAN (PETUGAS & ADMIN)
 *  File : includes/pengaduan_detail_page.php
 *
 *  Variabel yang harus disiapkan sebelum include:
 *    $rolePrefix : 'petugas' atau 'admin'
 *
 *  Petugas/Admin dapat mengubah status:
 *      Baru -> Diproses -> Selesai
 *  dan menuliskan tanggapan untuk pelapor.
 * =====================================================================
 */

$rolePrefix = $rolePrefix ?? 'petugas';
$user       = current_user();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$ambil = db()->prepare(
    'SELECT c.*, k.nama_kategori, u.nama AS nama_pelapor, u.username AS username_pelapor
     FROM complaints c
     JOIN categories k ON k.id = c.category_id
     JOIN users u      ON u.id = c.user_id
     WHERE c.id = ? LIMIT 1'
);
$ambil->execute([$id]);
$pengaduan = $ambil->fetch();

if (!$pengaduan) {
    set_flash('danger', 'Pengaduan tidak ditemukan.');
    redirect($rolePrefix . '/pengaduan.php');
}

$errors = [];

// Nilai awal textarea tanggapan (dipakai juga saat validasi gagal)
$tanggapanInput = $pengaduan['tanggapan'] ?? '';

// ---- Proses perubahan status & tanggapan -----------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $statusBaru     = (string) ($_POST['status'] ?? '');
    $tanggapan      = trim((string) ($_POST['tanggapan'] ?? ''));
    $tanggapanInput = $tanggapan;

    if (!in_array($statusBaru, ['Baru', 'Diproses', 'Selesai'], true)) {
        $errors[] = 'Status yang dipilih tidak valid.';
    }

    if ($statusBaru === 'Selesai' && $tanggapan === '' && empty($pengaduan['tanggapan'])) {
        $errors[] = 'Tanggapan wajib diisi sebelum pengaduan ditandai Selesai.';
    }

    if (!$errors) {
        $stmt = db()->prepare(
            'UPDATE complaints
             SET status = ?, tanggapan = ?, updated_at = NOW()
             WHERE id = ?'
        );
        $stmt->execute([
            $statusBaru,
            $tanggapan !== '' ? $tanggapan : $pengaduan['tanggapan'],
            $id,
        ]);

        set_flash('success', 'Pengaduan ' . $pengaduan['nomor_pengaduan'] . ' berhasil diperbarui.');
        redirect($rolePrefix . '/pengaduan_detail.php?id=' . $id);
    }
}

// ---- Timeline --------------------------------------------------------
$langkah = ['Baru', 'Diproses', 'Selesai'];
$posisi  = array_search($pengaduan['status'], $langkah, true);
$posisi  = $posisi === false ? 0 : $posisi;

$pageTitle    = 'Tangani Pengaduan';
$pageSubtitle = $pengaduan['nomor_pengaduan'];
require __DIR__ . '/header.php';
?>

<div class="mb-3 no-print">
    <a href="<?= base_url($rolePrefix . '/pengaduan.php') ?>" class="btn btn-sm btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
    </a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle me-1"></i>
        <?= e(implode(' ', $errors)) ?>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- ================= Kolom kiri: isi pengaduan ================= -->
    <div class="col-lg-7">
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

                <div class="detail-label">Pelapor</div>
                <div class="mb-4">
                    <div class="fw-semibold"><?= e($pengaduan['nama_pelapor']) ?></div>
                    <div class="text-muted small">@<?= e($pengaduan['username_pelapor']) ?></div>
                </div>

                <div class="detail-label">Tanggapan Tersimpan</div>
                <?php if (!empty($pengaduan['tanggapan'])): ?>
                    <div class="p-3 rounded-3" style="background:#f0fdf4;border:1px solid #bbf7d0">
                        <div class="text-pre-wrap"><?= nl2br(e($pengaduan['tanggapan'])) ?></div>
                        <div class="small text-muted mt-2">
                            Diperbarui: <?= e(tanggal_indo($pengaduan['updated_at'] ?? $pengaduan['tanggal'])) ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-light border mb-0 small text-muted">
                        Belum ada tanggapan untuk pengaduan ini.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Timeline -->
        <div class="card mt-4">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-activity card-ico"></i> Progres Penanganan
                </span>
            </div>
            <div class="card-body">
                <ul class="timeline">
                    <li class="text-success">
                        <span class="dot"></span>
                        <div class="fw-semibold text-dark">Pengaduan Diterima</div>
                        <div class="small text-muted"><?= e(tanggal_indo($pengaduan['tanggal'])) ?></div>
                    </li>
                    <li class="text-<?= $posisi >= 1 ? 'success' : 'secondary' ?>">
                        <span class="dot"></span>
                        <div class="fw-semibold text-dark">Sedang Diproses</div>
                        <div class="small text-muted">
                            <?= $posisi >= 1 ? 'Sudah ditangani petugas' : 'Menunggu tindak lanjut' ?>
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
    </div>

    <!-- ================= Kolom kanan: form tindak lanjut ================= -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-gear card-ico"></i> Tindak Lanjut
                </span>
            </div>
            <div class="card-body">
                <form method="post" action="<?= base_url($rolePrefix . '/pengaduan_detail.php?id=' . $id) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $id ?>">

                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold small">Status Pengaduan</label>
                        <select class="form-select" id="status" name="status" required>
                            <?php foreach (['Baru', 'Diproses', 'Selesai'] as $s): ?>
                                <option value="<?= $s ?>" <?= $pengaduan['status'] === $s ? 'selected' : '' ?>>
                                    <?= $s ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">
                            Alur normal: Baru &rarr; Diproses &rarr; Selesai.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tanggapan" class="form-label fw-semibold small">Tanggapan untuk Pelapor</label>
                        <textarea class="form-control" id="tanggapan" name="tanggapan" rows="6"
                                  placeholder="Tuliskan tindakan yang sudah/akan dilakukan..."><?= e($tanggapanInput) ?></textarea>
                        <div class="form-text">Wajib diisi bila status diubah menjadi <strong>Selesai</strong>.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </form>

                <hr>

                <div class="small text-muted">
                    <div class="d-flex justify-content-between py-1">
                        <span>Tanggal masuk</span>
                        <span><?= e(tanggal_indo($pengaduan['tanggal'])) ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Terakhir diubah</span>
                        <span><?= e(tanggal_indo($pengaduan['updated_at'] ?? $pengaduan['tanggal'])) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3 border-0" style="background:#eff6ff">
            <div class="card-body small text-muted">
                <i class="bi bi-info-circle text-primary me-1"></i>
                Pelapor dapat memantau perubahan status dan membaca tanggapan Anda
                secara langsung melalui menu <strong>Pengaduan Saya</strong>.
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
