<?php
/**
 * =====================================================================
 *  KUMPULAN FUNGSI BANTU (HELPER)
 *  File : helpers/functions.php
 *
 *  Berisi: keamanan output, URL, flash message, autentikasi & hak
 *          akses, CSRF, format tanggal, dan pembuatan nomor pengaduan.
 * =====================================================================
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

/* =====================================================================
 *  1. KEAMANAN OUTPUT
 * ===================================================================== */

/** Meng-escape teks agar aman ditampilkan di HTML (mencegah XSS). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/* =====================================================================
 *  2. URL & REDIRECT
 * ===================================================================== */

/** Membuat URL lengkap di dalam aplikasi. */
function base_url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

/** URL file di folder assets. */
function asset(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

/** Redirect lalu hentikan eksekusi script. */
function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Cek apakah menu sedang aktif (untuk class "active" di sidebar).
 *
 * @param string|string[] $path satu atau beberapa path relatif
 */
function menu_aktif(string|array $path): bool
{
    $current = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

    foreach ((array) $path as $item) {
        if (str_ends_with($current, '/' . ltrim($item, '/'))) {
            return true;
        }
    }

    return false;
}

/* =====================================================================
 *  3. FLASH MESSAGE (pesan sekali tampil)
 * ===================================================================== */

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/* =====================================================================
 *  4. PENYIMPANAN INPUT FORM (agar tidak hilang saat validasi gagal)
 * ===================================================================== */

function simpan_input(array $data): void
{
    $_SESSION['old'] = $data;
}

function old(string $key, string $default = ''): string
{
    return (string) ($_SESSION['old'][$key] ?? $default);
}

function bersihkan_input(): void
{
    unset($_SESSION['old']);
}

/* =====================================================================
 *  5. AUTENTIKASI & HAK AKSES
 * ===================================================================== */

function is_logged_in(): bool
{
    return !empty($_SESSION['user']['id']);
}

/** Mengambil data user yang sedang login dari session. */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Redirect ke halaman login bila belum login. */
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Silakan login terlebih dahulu.');
        redirect('login.php');
    }
}

/**
 * Membatasi halaman hanya untuk role tertentu.
 *
 * Contoh:
 *   require_role(['admin']);
 *   require_role(['petugas', 'admin']);
 */
function require_role(array $roles): void
{
    require_login();

    if (!in_array(current_user()['role'], $roles, true)) {
        set_flash('danger', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        redirect(dashboard_url());
    }
}

/** URL dashboard sesuai role user yang login. */
function dashboard_url(): string
{
    $role = current_user()['role'] ?? '';

    return match ($role) {
        'admin'   => 'admin/dashboard.php',
        'petugas' => 'petugas/dashboard.php',
        'pelapor' => 'pelapor/dashboard.php',
        default   => 'login.php',
    };
}

/** Label role yang enak dibaca. */
function label_role(string $role): string
{
    return match ($role) {
        'admin'   => 'Admin',
        'petugas' => 'Petugas',
        'pelapor' => 'Pelapor',
        default   => ucfirst($role),
    };
}

/* =====================================================================
 *  6. CSRF TOKEN (keamanan form)
 * ===================================================================== */

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/** Dipanggil di awal halaman yang menerima POST. */
function csrf_verify(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $token = $_POST['_csrf'] ?? '';

    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        set_flash('danger', 'Sesi formulir sudah kedaluwarsa. Silakan ulangi.');
        redirect('index.php');
    }
}

/* =====================================================================
 *  7. FORMAT TAMPILAN
 * ===================================================================== */

/** Badge Bootstrap sesuai status pengaduan. */
function status_badge(string $status): string
{
    [$warna, $ikon] = match ($status) {
        'Baru'     => ['secondary', 'bi-stars'],
        'Diproses' => ['warning', 'bi-hourglass-split'],
        'Selesai'  => ['success', 'bi-check2-circle'],
        default    => ['light', 'bi-question-circle'],
    };

    return '<span class="badge text-bg-' . $warna . '">'
        . '<i class="bi ' . $ikon . ' me-1"></i>' . e($status) . '</span>';
}

/** Tanggal format Indonesia: 01 Desember 2026, 09:30 */
function tanggal_indo(?string $datetime, bool $dengan_jam = true): string
{
    if (empty($datetime)) {
        return '-';
    }

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    $ts = strtotime($datetime);
    if ($ts === false) {
        return '-';
    }

    $hasil = date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);

    return $dengan_jam ? $hasil . ', ' . date('H:i', $ts) : $hasil;
}

/** Potong teks panjang agar rapi di tabel. */
function potong(string $teks, int $panjang = 70): string
{
    $teks = trim(preg_replace('/\s+/', ' ', $teks));

    return mb_strlen($teks) > $panjang
        ? mb_substr($teks, 0, $panjang) . '…'
        : $teks;
}

/** Inisial nama untuk avatar: "Rina Wulandari" -> "RW" */
function inisial(string $nama): string
{
    $kata  = preg_split('/\s+/', trim($nama)) ?: [];
    $kata  = array_slice($kata, 0, 2);
    $hasil = '';

    foreach ($kata as $k) {
        $hasil .= mb_strtoupper(mb_substr($k, 0, 1));
    }

    return $hasil !== '' ? $hasil : '?';
}

/** Nama hari + tanggal: "Selasa, 1 Desember 2026" */
function hari_indo(?string $tanggal = null): string
{
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $ts   = $tanggal ? strtotime($tanggal) : time();
    $ts   = $ts ?: time();

    return $hari[(int) date('w', $ts)] . ', ' . tanggal_indo(date('Y-m-d', $ts), false);
}

/* =====================================================================
 *  8. NOMOR PENGADUAN OTOMATIS
 *     Format: PGD-YYYYMMDD-0001 (urut per hari)
 * ===================================================================== */

function buat_nomor_pengaduan(): string
{
    $pdo    = db();
    $prefix = 'PGD-' . date('Ymd') . '-';

    $cari = $pdo->prepare(
        'SELECT nomor_pengaduan FROM complaints
         WHERE nomor_pengaduan LIKE ?
         ORDER BY id DESC LIMIT 1'
    );
    $cari->execute([$prefix . '%']);
    $terakhir = $cari->fetchColumn();

    $urut = $terakhir ? ((int) substr((string) $terakhir, -4)) + 1 : 1;

    // Pastikan nomor benar-benar belum dipakai (aman dari bentrok).
    $cek = $pdo->prepare('SELECT COUNT(*) FROM complaints WHERE nomor_pengaduan = ?');
    for ($i = 0; $i < 20; $i++) {
        $nomor = $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
        $cek->execute([$nomor]);

        if ((int) $cek->fetchColumn() === 0) {
            return $nomor;
        }
        $urut++;
    }

    return $prefix . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
}

/* =====================================================================
 *  9. PAGINATION SEDERHANA
 * ===================================================================== */

function total_halaman(int $totalData, int $perHalaman = 10): int
{
    return max(1, (int) ceil($totalData / $perHalaman));
}

function halaman_sekarang(): int
{
    return max(1, (int) ($_GET['hal'] ?? 1));
}

/**
 * Membuat tombol pagination Bootstrap.
 *
 * @param array $query Parameter GET lain yang harus dipertahankan (filter).
 */
function pagination(int $totalData, int $perHalaman, int $halaman, array $query = []): string
{
    $totalHalaman = total_halaman($totalData, $perHalaman);
    if ($totalHalaman <= 1) {
        return '';
    }

    $html = '<nav><ul class="pagination pagination-sm mb-0">';

    $buatLink = function (int $nomor, string $label, bool $aktif = false, bool $disabled = false) use ($query) {
        $query['hal'] = $nomor;
        $url  = '?' . http_build_query($query);
        $kelas = 'page-item' . ($aktif ? ' active' : '') . ($disabled ? ' disabled' : '');

        return '<li class="' . $kelas . '"><a class="page-link" href="' . e($url) . '">' . $label . '</a></li>';
    };

    $html .= $buatLink($halaman - 1, '&laquo;', false, $halaman <= 1);

    for ($i = 1; $i <= $totalHalaman; $i++) {
        // Tampilkan maksimal 7 nomor di sekitar halaman aktif.
        if ($totalHalaman > 7 && abs($i - $halaman) > 2 && $i !== 1 && $i !== $totalHalaman) {
            if (abs($i - $halaman) === 3) {
                $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
            }
            continue;
        }
        $html .= $buatLink($i, (string) $i, $i === $halaman);
    }

    $html .= $buatLink($halaman + 1, '&raquo;', false, $halaman >= $totalHalaman);
    $html .= '</ul></nav>';

    return $html;
}
