# Sistem Pengaduan Layanan Sekolah

Aplikasi web untuk menampung keluhan/aspirasi siswa (dan masyarakat sekolah) serta
memantau tindak lanjutnya. Dibuat dengan **PHP Native**, **MySQL/MariaDB**,
**HTML/CSS**, dan **Bootstrap 5**.

> Proyek Ujian Praktik — mencakup Job 1 s.d. Job 5
> (analisis & rancangan, database, login multi-user, fitur pengaduan, pengujian).

---

## 1. Fitur Berdasarkan Peran

| Peran | Hak Akses |
|-------|-----------|
| **Pelapor** (siswa/masyarakat) | Login, membuat pengaduan, melihat & memantau **hanya** pengaduan miliknya, membaca tanggapan petugas |
| **Petugas** | Login, melihat **semua** pengaduan, memfilter/mencari, mengubah status `Baru → Diproses → Selesai`, menulis tanggapan |
| **Admin** | Semua hak petugas + mengelola akun pengguna (tambah/ubah/hapus) dan mengelola kategori |

Fitur umum:

- Nomor pengaduan otomatis: `PGD-YYYYMMDD-0001`
- Tanggal dibuat otomatis
- Pencarian, filter status/kategori, dan pagination
- Badge status berwarna + timeline progres penanganan
- Flash message (notifikasi sekali tampil)
- Tampilan responsif (sidebar berubah menjadi off-canvas di HP)
- Aset Bootstrap disimpan **lokal** sehingga bisa dipakai tanpa internet

---

## 2. Teknologi

- PHP 8.x (PDO, session, `password_hash`)
- MySQL / MariaDB
- Bootstrap 5.3 + Bootstrap Icons (lokal di `assets/vendor`)
- HTML5 & CSS3

---

## 3. Struktur Folder

```
sistem layanan sekolah/
├── index.php                 # Router: arahkan ke login / dashboard sesuai role
├── login.php                 # Halaman login multi-user
├── logout.php                # Hapus session & kembali ke login
├── .htaccess                 # Matikan directory listing
│
├── config/
│   ├── config.php            # Session, timezone, APP_NAME, deteksi BASE_URL
│   └── database.php          # Koneksi PDO (db())
│
├── helpers/
│   └── functions.php         # Semua fungsi bantu (auth, CSRF, format, dll.)
│
├── includes/
│   ├── header.php            # Layout atas (sidebar + topbar + flash)
│   ├── sidebar.php           # Menu dinamis sesuai role
│   ├── footer.php            # Layout bawah + JS
│   ├── pengaduan_list_page.php    # Dipakai petugas/ & admin/
│   └── pengaduan_detail_page.php  # Dipakai petugas/ & admin/
│
├── admin/
│   ├── dashboard.php
│   ├── pengaduan.php
│   ├── pengaduan_detail.php
│   ├── users.php             # Daftar akun + hapus
│   ├── user_form.php         # Tambah / ubah akun
│   └── kategori.php          # CRUD kategori (1 file)
│
├── petugas/
│   ├── dashboard.php
│   ├── pengaduan.php
│   └── pengaduan_detail.php
│
├── pelapor/
│   ├── dashboard.php
│   ├── pengaduan.php
│   ├── pengaduan_tambah.php
│   └── pengaduan_detail.php
│
├── assets/
│   ├── css/style.css
│   └── vendor/               # Bootstrap & Icons (offline)
│
└── database/
    └── pengaduan_sekolah.sql # Struktur tabel + data dummy
```

---

## 4. Cara Instalasi

### Cara A — XAMPP (Apache + phpMyAdmin)

1. Letakkan folder ini di dalam `htdocs` XAMPP, misalnya
   `C:\xampp\htdocs\sistem layanan sekolah`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Menu **Import** → pilih `database/pengaduan_sekolah.sql` → **Go**.
   (Database `pengaduan_sekolah` akan dibuat otomatis.)
5. Buka `http://localhost/sistem%20layanan%20sekolah/`.
6. Login memakai akun demo di bawah.

> Jika Apache Anda memakai folder `htdocs` lain, sesuaikan lokasi folder proyek.

### Cara B — PHP Built-in Server (tanpa Apache)

```bash
cd "C:\xampp\htdocs\sistem layanan sekolah"
C:\xampp\php\php.exe -S localhost:8000
```

Lalu buka `http://localhost:8000`. (Database tetap harus di-import lebih dulu.)

### Konfigurasi database

Bila username/password MySQL Anda berbeda, ubah di `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'pengaduan_sekolah');
define('DB_USER', 'root');
define('DB_PASS', '');
```

---

## 5. Akun Demo

| Peran | Username | Password |
|-------|----------|----------|
| Admin | `admin` | `admin123` |
| Petugas | `petugas` | `petugas123` |
| Petugas 2 | `petugas2` | `petugas123` |
| Pelapor | `siswa` | `siswa123` |
| Pelapor 2 | `siswa2` | `siswa123` |
| Pelapor 3 | `siswa3` | `siswa123` |

Password disimpan dalam bentuk hash bcrypt (`password_hash`), **bukan** teks biasa.

> 💡 Di halaman login, kotak **Akun demo** bisa diklik — username & password
> langsung terisi otomatis, lalu tinggal tekan tombol **Login**.

### Tampilan halaman login

- Latar gradien navy elegan dengan **aurora (blob) yang bergerak** dan grid halus.
- **Teks berjalan (marquee)** bertema pengaduan sekolah di bagian atas.
- Kartu login animasi masuk, panel kiri dengan kilau & lingkaran berdenyut,
  logo beranimasi, serta tombol Login bergradien dengan efek kilau saat disentuh.
- Seluruh animasi otomatis nonaktif bila pengguna mengaktifkan
  *"reduce motion"* di sistem operasinya (`prefers-reduced-motion`).
- Gaya khusus login dipisah di `assets/css/login.css`.

### Tampilan halaman aplikasi (admin, petugas, pelapor)

- **Sidebar navy** dengan logo bergradien, ikon menu di dalam kotak kecil,
  penanda menu aktif bergradien + garis aksen cyan, kartu *"Layanan Aktif"*,
  dan kartu profil pengguna (avatar inisial) yang selalu menempel di bawah layar.
- **Topbar** berisi breadcrumb (Beranda → halaman), judul + deskripsi halaman,
  chip tanggal Indonesia, **lonceng notifikasi** dengan jumlah pengaduan yang
  perlu perhatian, dan menu profil pengguna.
- **Banner sambutan (hero)** bergradien dengan pola titik halus, badge peran,
  dan tombol aksi cepat — berbeda warna untuk admin (navy–teal),
  petugas (biru–teal), dan pelapor (biru–cyan).
- **Kartu statistik** dengan ikon berwarna, angka besar, keterangan pendukung,
  serta efek hover mengambang.
- **Tombol aksi cepat** (quick action) menuju menu yang paling sering dipakai.
- **Tabel** lebih rapi: nomor pengaduan tidak terpotong, avatar inisial pelapor,
  chip kategori, badge status berwarna, dan baris yang menyala saat disorot.
- **Detail pengaduan** memakai kartu berjudul ikon, timeline progres berwarna,
  serta kotak tanggapan yang mudah dibaca.
- Seluruh gaya aplikasi ada di `assets/css/style.css` (terpisah dari login).

---

## 6. Alur Sistem (Job 1)

```mermaid
flowchart TD
    A([Mulai]) --> B[Halaman Login]
    B --> C{Username & password valid?}
    C -- Tidak --> B
    C -- Ya --> D{Cek role}
    D -- Pelapor --> E[Dashboard Pelapor]
    D -- Petugas --> F[Dashboard Petugas]
    D -- Admin --> G[Dashboard Admin]

    E --> H[Isi Form Pengaduan]
    H --> I[Nomor & tanggal dibuat otomatis<br/>Status = Baru]
    I --> J[Pelapor memantau status]

    F --> K[Daftar semua pengaduan]
    G --> K
    K --> L[Detail pengaduan]
    L --> M[Ubah status + tulis tanggapan]
    M --> N{Status}
    N -- Diproses --> J
    N -- Selesai --> J
    J --> O([Selesai])
```

Rancangan halaman:

1. **Login** — form username & password, info akun demo.
2. **Dashboard Pelapor** — kartu statistik + tabel 5 pengaduan terakhir + tombol buat pengaduan.
3. **Dashboard Petugas** — statistik + daftar pengaduan yang perlu ditindaklanjuti.
4. **Dashboard Admin** — statistik pengguna & pengaduan + komposisi pengguna.
5. **Form Pengaduan** — pilih kategori, judul, isi.
6. **Daftar & Detail Pengaduan** — filter, status, timeline, form tindak lanjut.

---

## 7. Rancangan Database (Job 2)

```
users (1) ───< (N) complaints (N) >─── (1) categories
```

### Tabel `users`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT AI PK | primary key |
| nama | VARCHAR(100) | nama lengkap |
| username | VARCHAR(50) UNIQUE | untuk login |
| password | VARCHAR(255) | hash bcrypt |
| role | ENUM('pelapor','petugas','admin') | hak akses |
| created_at | TIMESTAMP | waktu dibuat |

### Tabel `categories`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT AI PK | primary key |
| nama_kategori | VARCHAR(100) | nama kategori |

### Tabel `complaints`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT AI PK | primary key |
| nomor_pengaduan | VARCHAR(30) UNIQUE | `PGD-YYYYMMDD-0001` |
| user_id | INT FK → users.id | pelapor |
| category_id | INT FK → categories.id | kategori |
| judul | VARCHAR(150) | ringkasan masalah |
| isi | TEXT | uraian pengaduan |
| tanggal | DATETIME | otomatis `NOW()` |
| status | ENUM('Baru','Diproses','Selesai') | status penanganan |
| tanggapan | TEXT NULL | balasan petugas |
| updated_at | TIMESTAMP | otomatis saat diubah |

> `tanggapan` dan `updated_at` adalah **tambahan** agar pelapor bisa membaca
> balasan petugas dan melihat kapan terakhir diperbarui.

---

## 8. Penjelasan Kode Penting

### 8.1 Koneksi database (PDO)

`config/database.php` membuat satu koneksi yang dipakai bersama:

```php
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host=localhost;dbname=pengaduan_sekolah;charset=utf8mb4', 'root', '', [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
```

### 8.2 Login & session (Job 3)

`login.php` — cek username, lalu `password_verify()`:

```php
$stmt = db()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);          // cegah session fixation
    $_SESSION['user'] = [
        'id'       => (int) $user['id'],
        'nama'     => $user['nama'],
        'username' => $user['username'],
        'role'     => $user['role'],
    ];
    redirect(dashboard_url());
}
```

### 8.3 Pembatasan hak akses

Setiap halaman diawali pemanggilan role:

```php
require_role(['admin']);              // admin/admin/dashboard.php
require_role(['petugas']);            // petugas/dashboard.php
require_role(['pelapor']);            // pelapor/dashboard.php
```

Fungsi di `helpers/functions.php`:

```php
function require_role(array $roles): void
{
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        set_flash('danger', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        redirect(dashboard_url());
    }
}
```

### 8.4 Membuat pengaduan + nomor otomatis (Job 4)

```php
$nomor = buat_nomor_pengaduan();   // PGD-20261201-0001

$stmt = db()->prepare(
    'INSERT INTO complaints (nomor_pengaduan, user_id, category_id, judul, isi, tanggal, status)
     VALUES (?, ?, ?, ?, ?, NOW(), "Baru")'
);
$stmt->execute([$nomor, $user['id'], $categoryId, $judul, $isi]);
```

`buat_nomor_pengaduan()` mencari nomor terakhir **hari itu**, menambah 1, lalu
memastikan nomornya belum terpakai.

### 8.5 Pelapor hanya melihat miliknya sendiri

Semua query pelapor **selalu** difilter `user_id` dari session:

```php
$stmt = db()->prepare(
    'SELECT ... FROM complaints WHERE user_id = ? AND id = ?'
);
$stmt->execute([$user['id'], $id]);
```

Jika data bukan miliknya, `fetch()` mengembalikan `false` → diarahkan kembali
dengan pesan error.

### 8.6 Petugas mengubah status

```php
$stmt = db()->prepare(
    'UPDATE complaints SET status = ?, tanggapan = ?, updated_at = NOW() WHERE id = ?'
);
$stmt->execute([$statusBaru, $tanggapan, $id]);
```

Status divalidasi hanya boleh `Baru`, `Diproses`, atau `Selesai`. Status
`Selesai` mewajibkan ada tanggapan.

---

## 9. Keamanan yang Diterapkan

| Ancaman | Penanggulangan |
|---------|----------------|
| SQL Injection | Semua query memakai **prepared statement** PDO |
| XSS | Semua output di-escape dengan `e()` (`htmlspecialchars`) |
| Password bocor | `password_hash()` + `password_verify()` |
| Session hijacking | `session_regenerate_id(true)` saat login |
| CSRF | Token `_csrf` di setiap form + `csrf_verify()` |
| Akses tanpa login | `require_login()` / `require_role()` |
| Akses file sensitif | `.htaccess` menolak folder `config/`, `helpers/`, `includes/`, `database/` |
| Hapus data tidak sengaja | Konfirmasi `data-confirm` + aksi hapus memakai POST |

---

## 10. Hasil Pengujian (Job 5)

Pengujian dijalankan otomatis terhadap server lokal:

| No | Skenario | Hasil |
|----|----------|-------|
| 1 | Halaman login tampil tanpa error | ✅ |
| 2 | Login admin → dashboard admin | ✅ |
| 3 | Login dengan password salah → pesan error | ✅ |
| 4 | Semua halaman admin dapat dibuka | ✅ |
| 5 | Pelapor membuka halaman admin → ditolak | ✅ |
| 6 | Pelapor membuat pengaduan → nomor otomatis, status Baru | ✅ |
| 7 | Validasi form kosong | ✅ |
| 8 | Petugas mengubah status + tanggapan | ✅ |
| 9 | Selesai tanpa tanggapan ditolak | ✅ |
| 10 | Admin tambah kategori & akun | ✅ |
| 11 | Akun baru bisa login & logout | ✅ |
| 12 | Akses halaman tanpa login → dialihkan ke login | ✅ |
| 13 | Pencarian & filter status/kategori di daftar pengaduan | ✅ |
| 14 | Filter role pada manajemen akun | ✅ |
| 15 | Pagination daftar pengaduan | ✅ |

---

## 11. Troubleshooting

| Masalah | Solusi |
|---------|--------|
| "Koneksi database gagal" | Jalankan MySQL, import SQL, cek `config/database.php` |
| Halaman blank | Aktifkan `display_errors` di `config/config.php`, cek log Apache |
| CSS tidak muncul | Pastikan folder `assets/` ikut tersalin |
| Login selalu gagal | Pastikan data dummy ter-import (password sudah di-hash) |
| 404 di Apache | Pastikan folder proyek berada di `htdocs` Apache yang sedang berjalan |

---

## 12. Ide Pengembangan Lanjutan

- Upload lampiran foto pada pengaduan
- Notifikasi email/WhatsApp saat status berubah
- Riwayat perubahan status (tabel `complaint_logs`)
- Grafik statistik pengaduan per kategori
- Export laporan ke PDF/Excel
- Fitur balasan dua arah (diskusi pelapor ↔ petugas)
