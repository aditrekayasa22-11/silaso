<?php
/**
 * =====================================================================
 *  FORM BUAT PENGADUAN (PELAPOR)
 *  File : pelapor/pengaduan_tambah.php
 *
 *  Nomor pengaduan & tanggal dibuat otomatis oleh sistem.
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['pelapor']);

$user     = current_user();
$errors   = [];
$kategori = db()->query('SELECT * FROM categories ORDER BY nama_kategori')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $judul      = trim((string) ($_POST['judul'] ?? ''));
    $isi        = trim((string) ($_POST['isi'] ?? ''));

    // ---- Validasi ----------------------------------------------------
    if ($categoryId <= 0) {
        $errors['category_id'] = 'Silakan pilih kategori pengaduan.';
    } else {
        $cek = db()->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $cek->execute([$categoryId]);
        if ((int) $cek->fetchColumn() === 0) {
            $errors['category_id'] = 'Kategori tidak ditemukan.';
        }
    }

    if ($judul === '') {
        $errors['judul'] = 'Judul pengaduan wajib diisi.';
    } elseif (mb_strlen($judul) < 5) {
        $errors['judul'] = 'Judul minimal 5 karakter.';
    } elseif (mb_strlen($judul) > 150) {
        $errors['judul'] = 'Judul maksimal 150 karakter.';
    }

    if ($isi === '') {
        $errors['isi'] = 'Isi pengaduan wajib diisi.';
    } elseif (mb_strlen($isi) < 15) {
        $errors['isi'] = 'Ceritakan lebih detail, minimal 15 karakter.';
    }

    // ---- Simpan ------------------------------------------------------
    if (!$errors) {
        $nomor = buat_nomor_pengaduan();

        $stmt = db()->prepare(
            'INSERT INTO complaints (nomor_pengaduan, user_id, category_id, judul, isi, tanggal, status)
             VALUES (?, ?, ?, ?, ?, NOW(), "Baru")'
        );
        $stmt->execute([$nomor, $user['id'], $categoryId, $judul, $isi]);

        $idBaru = (int) db()->lastInsertId();
        bersihkan_input();

        set_flash('success', 'Pengaduan berhasil dikirim dengan nomor ' . $nomor . '.');
        redirect('pelapor/pengaduan_detail.php?id=' . $idBaru);
    }

    // Simpan isi form agar tidak hilang saat ada error
    simpan_input(['category_id' => (string) $categoryId, 'judul' => $judul, 'isi' => $isi]);
}

$pageTitle    = 'Buat Pengaduan';
$pageSubtitle = 'Sampaikan keluhan atau masukan Anda';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-pencil-square card-ico"></i> Formulir Pengaduan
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

                <form method="post" action="<?= base_url('pelapor/pengaduan_tambah.php') ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-semibold">
                            Kategori <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">-- Pilih kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= (int) $k['id'] ?>"
                                    <?= (string) $k['id'] === old('category_id') ? 'selected' : '' ?>>
                                    <?= e($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Pilih kategori yang paling sesuai dengan pengaduan Anda.</div>
                    </div>

                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">
                            Judul Pengaduan <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="judul" name="judul"
                               value="<?= e(old('judul')) ?>" maxlength="150"
                               placeholder="Contoh: AC ruang kelas X IPA 2 tidak dingin" required>
                        <div class="form-text">Tuliskan inti masalah dalam satu kalimat singkat.</div>
                    </div>

                    <div class="mb-4">
                        <label for="isi" class="form-label fw-semibold">
                            Isi Pengaduan <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="isi" name="isi" rows="7"
                                  placeholder="Jelaskan kronologi, lokasi, dan detail masalah yang Anda temui..."
                                  required><?= e(old('isi')) ?></textarea>
                        <div class="form-text">
                            Semakin detail laporan Anda, semakin cepat petugas menindaklanjutinya.
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-3">
                            <i class="bi bi-send me-1"></i> Kirim Pengaduan
                        </button>
                        <a href="<?= base_url('pelapor/dashboard.php') ?>" class="btn btn-light border">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-lightbulb card-ico"></i> Panduan
                </span>
            </div>
            <div class="card-body small text-muted">
                <ol class="ps-3 mb-0">
                    <li class="mb-2">Pilih kategori yang sesuai.</li>
                    <li class="mb-2">Tulis judul yang jelas dan spesifik.</li>
                    <li class="mb-2">Jelaskan lokasi, waktu, dan detail kejadian.</li>
                    <li class="mb-2">Setelah dikirim, Anda mendapat nomor pengaduan.</li>
                    <li>Pantau status di menu <strong>Pengaduan Saya</strong>.</li>
                </ol>
            </div>
        </div>

        <div class="card mt-3 border-0" style="background:#eff6ff">
            <div class="card-body small">
                <div class="fw-semibold text-primary mb-1">
                    <i class="bi bi-info-circle me-1"></i> Status pengaduan
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?= status_badge('Baru') ?>
                    <?= status_badge('Diproses') ?>
                    <?= status_badge('Selesai') ?>
                </div>
                <hr class="my-2">
                <div class="text-muted">
                    <strong>Baru</strong> = belum ditangani, <strong>Diproses</strong> = sedang
                    ditindaklanjuti, <strong>Selesai</strong> = sudah tuntas.
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
