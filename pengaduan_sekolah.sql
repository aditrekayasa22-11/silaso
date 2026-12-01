-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 07:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`) VALUES
(1, 'Fasilitas Sekolah'),
(2, 'Kebersihan'),
(3, 'Keamanan'),
(4, 'Akademik'),
(5, 'Pelayanan Administrasi'),
(6, 'Lainnya');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `nomor_pengaduan` varchar(30) NOT NULL COMMENT 'contoh: PGD-20261201-0001',
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  `tanggapan` text DEFAULT NULL COMMENT 'balasan/tindak lanjut petugas',
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `nomor_pengaduan`, `user_id`, `category_id`, `judul`, `isi`, `tanggal`, `status`, `tanggapan`, `updated_at`) VALUES
(1, 'PGD-20261120-0001', 4, 1, 'AC ruang kelas X IPA 2 tidak dingin', 'AC di ruang kelas X IPA 2 sudah dua minggu tidak dingin. Saat jam pelajaran siang ruangan sangat panas sehingga siswa sulit berkonsentrasi.', '2026-11-20 08:15:00', 'Selesai', 'Terima kasih atas laporannya. Teknisi sudah memperbaiki AC pada 22 November 2026.', NULL),
(2, 'PGD-20261122-0001', 5, 2, 'Sampah di kantin menumpuk', 'Tempat sampah di area kantin sudah penuh dan tidak diangkut sejak Jumat. Bau tidak sedap mulai mengganggu.', '2026-11-22 10:05:00', 'Diproses', 'Laporan sudah diteruskan ke petugas kebersihan sekolah.', NULL),
(3, 'PGD-20261124-0001', 6, 3, 'Lampu koridor lantai 2 mati', 'Lampu koridor lantai 2 dekat tangga mati sejak Senin. Koridor menjadi gelap saat pulang sekolah.', '2026-11-24 14:30:00', 'Diproses', 'Sedang dijadwalkan penggantian lampu oleh bagian sarana prasarana.', NULL),
(4, 'PGD-20261125-0001', 4, 4, 'Nilai tugas mapel Matematika belum masuk', 'Nilai tugas bab 3 mata pelajaran Matematika belum muncul di aplikasi rapor padahal tugas sudah dikumpulkan.', '2026-11-25 09:45:00', 'Baru', NULL, NULL),
(5, 'PGD-20261126-0001', 5, 5, 'Antrean pembayaran administrasi terlalu lama', 'Loket pembayaran administrasi hanya buka satu loket padahal antrean sangat panjang saat jam istirahat.', '2026-11-26 11:20:00', 'Selesai', 'rrrf', '2026-12-01 06:15:51'),
(6, 'PGD-20261128-0001', 6, 1, 'Kursi kelas XI IPS 1 banyak yang rusak', 'Ada 7 kursi di kelas XI IPS 1 yang sandarannya patah sehingga tidak nyaman dipakai belajar.', '2026-11-28 07:55:00', 'Diproses', NULL, '2026-12-01 06:06:16');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'disimpan dengan password_hash()',
  `role` enum('pelapor','petugas','admin') NOT NULL DEFAULT 'pelapor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Administrator Sekolah', 'admin', '$2y$10$VNAIJpQkDEZel2AbbDK0X.uqnE/RPz4ZSOirjeTTxkdUsUwBWWmIi', 'admin', '2026-12-01 04:05:55'),
(2, 'Budi Santoso', 'petugas', '$2y$10$BMHJDaCJEVGJwXPsikHvPewbtue2NKI5ckdLip0AhW40sqp1YW6J6', 'petugas', '2026-12-01 04:05:55'),
(3, 'Siti Aminah', 'petugas2', '$2y$10$BMHJDaCJEVGJwXPsikHvPewbtue2NKI5ckdLip0AhW40sqp1YW6J6', 'petugas', '2026-12-01 04:05:55'),
(4, 'Rina Wulandari', 'siswa', '$2y$10$ESmAbxOKPf4X324RsAAvFe3A/fJ4llPecPlCRVKZPkNjPhtocAwIS', 'pelapor', '2026-12-01 04:05:55'),
(5, 'Andi Pratama', 'siswa2', '$2y$10$ESmAbxOKPf4X324RsAAvFe3A/fJ4llPecPlCRVKZPkNjPhtocAwIS', 'pelapor', '2026-12-01 04:05:55'),
(6, 'Dewi Lestari', 'siswa3', '$2y$10$ESmAbxOKPf4X324RsAAvFe3A/fJ4llPecPlCRVKZPkNjPhtocAwIS', 'pelapor', '2026-12-01 04:05:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_complaints_nomor` (`nomor_pengaduan`),
  ADD KEY `idx_complaints_user` (`user_id`),
  ADD KEY `idx_complaints_category` (`category_id`),
  ADD KEY `idx_complaints_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `fk_complaints_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_complaints_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
