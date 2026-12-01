-- =====================================================================
--  SISTEM PENGADUAN LAYANAN SEKOLAH
--  File    : database/pengaduan_sekolah.sql
--  Fungsi  : Membuat database, tabel, dan data awal (dummy)
--  Catatan : Import melalui phpMyAdmin, atau jalankan perintah:
--            mysql -u root -p < database/pengaduan_sekolah.sql
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `pengaduan_sekolah`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `pengaduan_sekolah`;

-- ---------------------------------------------------------------------
-- Hapus tabel lama (urutan penting: anak dulu, baru induk)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `complaints`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- ---------------------------------------------------------------------
-- 1. Tabel users : menyimpan akun semua peran
-- ---------------------------------------------------------------------
CREATE TABLE `users` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `nama`       VARCHAR(100) NOT NULL,
    `username`   VARCHAR(50)  NOT NULL,
    `password`   VARCHAR(255) NOT NULL COMMENT 'disimpan dengan password_hash()',
    `role`       ENUM('pelapor','petugas','admin') NOT NULL DEFAULT 'pelapor',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. Tabel categories : kategori pengaduan
-- ---------------------------------------------------------------------
CREATE TABLE `categories` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `nama_kategori` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. Tabel complaints : data pengaduan
-- ---------------------------------------------------------------------
CREATE TABLE `complaints` (
    `id`              INT AUTO_INCREMENT PRIMARY KEY,
    `nomor_pengaduan` VARCHAR(30)  NOT NULL COMMENT 'contoh: PGD-20261201-0001',
    `user_id`         INT          NOT NULL,
    `category_id`     INT          NOT NULL,
    `judul`           VARCHAR(150) NOT NULL,
    `isi`             TEXT         NOT NULL,
    `tanggal`         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status`          ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
    `tanggapan`       TEXT         NULL COMMENT 'balasan/tindak lanjut petugas',
    `updated_at`      TIMESTAMP    NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_complaints_nomor` (`nomor_pengaduan`),
    KEY `idx_complaints_user` (`user_id`),
    KEY `idx_complaints_category` (`category_id`),
    KEY `idx_complaints_status` (`status`),
    CONSTRAINT `fk_complaints_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_complaints_category`
        FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
--  DATA AWAL (DUMMY)
--  Password asli (untuk login):
--    admin   -> admin123
--    petugas -> petugas123
--    siswa   -> siswa123
-- =====================================================================
INSERT INTO `users` (`nama`, `username`, `password`, `role`) VALUES
('Administrator Sekolah', 'admin',   '$2y$10$VNAIJpQkDEZel2AbbDK0X.uqnE/RPz4ZSOirjeTTxkdUsUwBWWmIi', 'admin'),
('Budi Santoso',          'petugas', '$2y$10$BMHJDaCJEVGJwXPsikHvPewbtue2NKI5ckdLip0AhW40sqp1YW6J6', 'petugas'),
('Siti Aminah',           'petugas2','$2y$10$BMHJDaCJEVGJwXPsikHvPewbtue2NKI5ckdLip0AhW40sqp1YW6J6', 'petugas'),
('Rina Wulandari',        'siswa',   '$2y$10$ESmAbxOKPf4X324RsAAvFe3A/fJ4llPecPlCRVKZPkNjPhtocAwIS', 'pelapor'),
('Andi Pratama',          'siswa2',  '$2y$10$ESmAbxOKPf4X324RsAAvFe3A/fJ4llPecPlCRVKZPkNjPhtocAwIS', 'pelapor'),
('Dewi Lestari',          'siswa3',  '$2y$10$ESmAbxOKPf4X324RsAAvFe3A/fJ4llPecPlCRVKZPkNjPhtocAwIS', 'pelapor');

INSERT INTO `categories` (`nama_kategori`) VALUES
('Fasilitas Sekolah'),
('Kebersihan'),
('Keamanan'),
('Akademik'),
('Pelayanan Administrasi'),
('Lainnya');

INSERT INTO `complaints`
(`nomor_pengaduan`, `user_id`, `category_id`, `judul`, `isi`, `tanggal`, `status`, `tanggapan`) VALUES
('PGD-20261120-0001', 4, 1, 'AC ruang kelas X IPA 2 tidak dingin',
 'AC di ruang kelas X IPA 2 sudah dua minggu tidak dingin. Saat jam pelajaran siang ruangan sangat panas sehingga siswa sulit berkonsentrasi.',
 '2026-11-20 08:15:00', 'Selesai', 'Terima kasih atas laporannya. Teknisi sudah memperbaiki AC pada 22 November 2026.'),

('PGD-20261122-0001', 5, 2, 'Sampah di kantin menumpuk',
 'Tempat sampah di area kantin sudah penuh dan tidak diangkut sejak Jumat. Bau tidak sedap mulai mengganggu.',
 '2026-11-22 10:05:00', 'Diproses', 'Laporan sudah diteruskan ke petugas kebersihan sekolah.'),

('PGD-20261124-0001', 6, 3, 'Lampu koridor lantai 2 mati',
 'Lampu koridor lantai 2 dekat tangga mati sejak Senin. Koridor menjadi gelap saat pulang sekolah.',
 '2026-11-24 14:30:00', 'Diproses', 'Sedang dijadwalkan penggantian lampu oleh bagian sarana prasarana.'),

('PGD-20261125-0001', 4, 4, 'Nilai tugas mapel Matematika belum masuk',
 'Nilai tugas bab 3 mata pelajaran Matematika belum muncul di aplikasi rapor padahal tugas sudah dikumpulkan.',
 '2026-11-25 09:45:00', 'Baru', NULL),

('PGD-20261126-0001', 5, 5, 'Antrean pembayaran administrasi terlalu lama',
 'Loket pembayaran administrasi hanya buka satu loket padahal antrean sangat panjang saat jam istirahat.',
 '2026-11-26 11:20:00', 'Baru', NULL),

('PGD-20261128-0001', 6, 1, 'Kursi kelas XI IPS 1 banyak yang rusak',
 'Ada 7 kursi di kelas XI IPS 1 yang sandarannya patah sehingga tidak nyaman dipakai belajar.',
 '2026-11-28 07:55:00', 'Baru', NULL);
