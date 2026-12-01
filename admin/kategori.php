<?php
/**
 * =====================================================================
 *  MANAJEMEN KATEGORI (ADMIN)
 *  File : admin/kategori.php
 *
 *  Satu file untuk tambah, ubah, dan hapus kategori.
 * =====================================================================
 */

require_once __DIR__ . '/../helpers/functions.php';
require_role(['admin']);

$errors = [];
$edit   = null;

// ---- Proses simpan / hapus -------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $aksi = (string) ($_POST['aksi'] ?? '');

    // ----- Hapus -----
    if ($aksi === 'hapus') {
        $idHapus = (int) ($_POST['id'] ?? 0);

        $cek = db()->prepare('SELECT COUNT(*) FROM complaints WHERE category_id = ?');
        $cek->execute([$idHapus]);
        if ((int) $cek->fetchColumn() > 0) {
            set_flash('danger', 'Kategori tidak bisa dihapus karena masih dipakai pengaduan.');
            redirect('admin/kategori.php');
        }

        $stmt = db()->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$idHapus]);

        set_flash('success', 'Kategori berhasil dihapus.');
        redirect('admin/kategori.php');
    }

    // ----- Tambah / Ubah -----
    $idKategori = (int) ($_POST['id'] ?? 0);
    $nama       = trim((string) ($_POST['nama_kategori'] ?? ''));

    if ($nama === '') {
        $errors[] = 'Nama kategori wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $errors[] = 'Nama kategori maksimal 100 karakter.';
    } else {
        $sql  = 'SELECT COUNT(*) FROM categories WHERE LOWER(nama_kategori) = LOWER(?)'
              . ($idKategori > 0 ? ' AND id <> ?' : '');
        $stmt = db()->prepare($sql);
        $stmt->execute($idKategori > 0 ? [$nama, $idKategori] : [$nama]);
        if ((int) $stmt->fetchColumn() > 0) {
            $errors[] = 'Nama kategori sudah ada.';
        }
    }

    if (!$errors) {
        if ($idKategori > 0) {
            $stmt = db()->prepare('UPDATE categories SET nama_kategori = ? WHERE id = ?');
            $stmt->execute([$nama, $idKategori]);
            set_flash('success', 'Kategori berhasil diperbarui.');
        } else {
            $stmt = db()->prepare('INSERT INTO categories (nama_kategori) VALUES (?)');
            $stmt->execute([$nama]);
            set_flash('success', 'Kategori baru berhasil ditambahkan.');
        }

        redirect('admin/kategori.php');
    }

    // Gagal validasi: tetap tampilkan form dengan data terisi
    $edit = ['id' => $idKategori, 'nama_kategori' => $nama];
}

// ---- Mode ubah (dari tombol pensil) ---------------------------------
if ($edit === null && isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}

// ---- Daftar kategori -------------------------------------------------
$daftar = db()->query(
    'SELECT k.*, (SELECT COUNT(*) FROM complaints c WHERE c.category_id = k.id) AS jumlah
     FROM categories k
     ORDER BY k.nama_kategori ASC'
)->fetchAll();

$pageTitle    = 'Kategori Pengaduan';
$pageSubtitle = 'Kelola kategori yang bisa dipilih pelapor';
require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle me-1"></i><?= e(implode(' ', $errors)) ?>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-<?= $edit ? 'pencil-square' : 'plus-circle' ?> card-ico"></i>
                    <?= $edit ? 'Ubah Kategori' : 'Tambah Kategori' ?>
                </span>
            </div>
            <div class="card-body">
                <form method="post" action="<?= base_url('admin/kategori.php') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="simpan">
                    <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">

                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label fw-semibold small">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori"
                               value="<?= e($edit['nama_kategori'] ?? '') ?>" maxlength="100"
                               placeholder="Contoh: Fasilitas Sekolah" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> <?= $edit ? 'Simpan' : 'Tambah' ?>
                        </button>
                        <?php if ($edit): ?>
                            <a href="<?= base_url('admin/kategori.php') ?>" class="btn btn-light border">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span class="card-title-text">
                    <i class="bi bi-tags card-ico"></i> Daftar Kategori (<?= count($daftar) ?>)
                </span>
            </div>

            <?php if (!$daftar): ?>
                <div class="empty-state">
                    <div class="es-icon"><i class="bi bi-tags"></i></div>
                    Belum ada kategori.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width:56px">#</th>
                                <th>Nama Kategori</th>
                                <th>Dipakai</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftar as $i => $row): ?>
                                <tr>
                                    <td class="text-muted"><?= $i + 1 ?></td>
                                    <td class="fw-semibold"><?= e($row['nama_kategori']) ?></td>
                                    <td>
                                        <span class="badge text-bg-light border"><?= (int) $row['jumlah'] ?> pengaduan</span>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-light border"
                                           href="<?= base_url('admin/kategori.php?edit=' . (int) $row['id']) ?>">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="post" action="<?= base_url('admin/kategori.php') ?>" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    data-confirm="Hapus kategori <?= e($row['nama_kategori']) ?>?">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
