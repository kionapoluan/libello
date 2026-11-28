-- ======================================================
-- 03 - Dashboard Admin
-- Tabel pendukung statistik/sidebar: pinjam, denda, pinjam_request, gosend_return
-- Butuh dijalankan SETELAH: 01_auth.sql dan 02_kategori_buku.sql
-- Tinggal Import file ini di phpMyAdmin (bisa diulang di DB kosong).
-- ======================================================
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `libello` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `libello`;

-- ---------- tabel `pinjam` ----------
CREATE TABLE `pinjam` (
  `id` int NOT NULL,
  `buku_id` int NOT NULL,
  `anggota_id` int NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan') COLLATE utf8mb4_general_ci DEFAULT 'dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pinjam` (`id`, `buku_id`, `anggota_id`, `tgl_pinjam`, `tgl_kembali`, `status`) VALUES
(1, 14, 3, '2026-04-09', '2026-04-09', 'dikembalikan'),
(2, 10, 3, '2026-04-09', '2026-04-09', 'dikembalikan'),
(3, 8, 3, '2026-04-09', '2026-04-09', 'dikembalikan'),
(4, 26, 3, '2026-04-09', '2026-04-09', 'dikembalikan'),
(5, 26, 3, '2026-04-09', '2026-04-09', 'dikembalikan'),
(6, 22, 3, '2026-04-09', '2026-04-09', 'dikembalikan'),
(7, 95, 3, '2026-04-09', '2026-04-09', 'dikembalikan'),
(8, 15, 3, '2026-04-09', '2026-04-09', 'dikembalikan'),
(9, 12, 3, '2026-04-09', '2026-04-09', 'dikembalikan'),
(10, 10, 3, '2026-04-09', '2026-04-12', 'dikembalikan'),
(11, 52, 3, '2026-04-09', '2026-04-12', 'dikembalikan'),
(12, 59, 3, '2026-04-09', '2026-04-12', 'dikembalikan'),
(13, 26, 3, '2026-04-10', '2026-04-13', 'dipinjam'),
(14, 108, 5, '2026-04-12', '2026-04-13', 'dipinjam'),
(15, 22, 3, '2026-04-12', '2026-04-14', 'dipinjam'),
(16, 8, 3, '2026-04-12', '2026-04-14', 'dipinjam'),
(17, 28, 3, '2026-04-12', '2026-04-13', 'dipinjam'),
(18, 9, 5, '2026-04-12', '2026-04-13', 'dipinjam'),
(19, 17, 3, '2026-04-12', '2026-04-13', 'dipinjam'),
(20, 89, 3, '2026-04-13', '2026-04-14', 'dipinjam');

-- --------------------------------------------------------

ALTER TABLE `pinjam`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buku_id` (`buku_id`),
  ADD KEY `anggota_id` (`anggota_id`);

ALTER TABLE `pinjam`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

-- ---------- tabel `denda` ----------
CREATE TABLE `denda` (
  `id` int NOT NULL,
  `pinjam_id` int NOT NULL,
  `jumlah_denda` decimal(10,2) NOT NULL,
  `status_bayar` enum('belum','lunas') DEFAULT 'belum',
  `tgl_bayar` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `denda` (`id`, `pinjam_id`, `jumlah_denda`, `status_bayar`, `tgl_bayar`, `created_at`) VALUES
(1, 19, 10000.00, 'lunas', '2026-04-14 21:47:06', '2026-04-14 05:28:59'),
(2, 18, 80000.00, 'belum', NULL, '2026-04-14 05:29:04'),
(3, 17, 10000.00, 'lunas', '2026-04-14 19:11:52', '2026-04-14 05:29:10'),
(4, 14, 80000.00, 'belum', NULL, '2026-04-14 05:29:19'),
(5, 13, 80000.00, 'belum', '2026-04-14 19:11:41', '2026-04-14 05:29:24');

-- --------------------------------------------------------

ALTER TABLE `denda`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `denda`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

-- ---------- tabel `pinjam_request` ----------
CREATE TABLE `pinjam_request` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `buku_id` int NOT NULL,
  `tgl_request` date NOT NULL,
  `tgl_kembali_rencana` date DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_general_ci,
  `status` enum('menunggu','disetujui','ditolak') COLLATE utf8mb4_general_ci DEFAULT 'menunggu',
  `admin_note` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pinjam_request` (`id`, `user_id`, `buku_id`, `tgl_request`, `tgl_kembali_rencana`, `catatan`, `status`, `admin_note`, `created_at`) VALUES
(1, 4, 10, '2026-04-09', '2026-04-14', 'mau dibaca', 'disetujui', '', '2026-04-09 09:20:18'),
(2, 4, 52, '2026-04-09', '2026-04-11', 'mau dibaca', 'disetujui', 'dijaga buku dengan baik', '2026-04-09 10:35:18'),
(3, 4, 59, '2026-04-09', '2026-04-16', NULL, 'disetujui', '', '2026-04-09 12:39:25'),
(4, 4, 26, '2026-04-10', '2026-04-13', 'cgcgjyjy', 'disetujui', 'ya ambuil', '2026-04-10 12:19:29'),
(5, 6, 108, '2026-04-11', '2026-04-13', NULL, 'disetujui', '45452', '2026-04-11 15:14:10'),
(6, 4, 22, '2026-04-12', '2026-04-14', NULL, 'disetujui', '', '2026-04-12 15:34:52'),
(7, 4, 8, '2026-04-12', '2026-04-14', 'guhvkb', 'disetujui', '', '2026-04-12 15:36:23'),
(8, 6, 9, '2026-04-12', '2026-04-13', NULL, 'disetujui', '', '2026-04-12 16:38:14'),
(9, 4, 28, '2026-04-12', '2026-04-13', NULL, 'disetujui', '', '2026-04-12 16:38:43'),
(10, 4, 17, '2026-04-12', '2026-04-13', NULL, 'disetujui', '', '2026-04-12 16:41:02'),
(11, 4, 89, '2026-04-13', '2026-04-14', NULL, 'disetujui', '', '2026-04-13 02:26:08'),
(12, 4, 12, '2026-04-17', '2026-04-18', NULL, 'menunggu', NULL, '2026-04-17 12:11:28'),
(13, 6, 12, '2026-04-17', '2026-04-19', NULL, 'menunggu', NULL, '2026-04-17 12:12:48'),
(14, 8, 16, '2026-04-17', '2026-04-20', NULL, 'menunggu', NULL, '2026-04-17 12:13:48'),
(15, 5, 25, '2026-04-17', '2026-04-21', NULL, 'menunggu', NULL, '2026-04-17 12:15:27');

-- --------------------------------------------------------

ALTER TABLE `pinjam_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buku_id` (`buku_id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `pinjam_request`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

-- ---------- tabel `gosend_return` ----------
CREATE TABLE `gosend_return` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pinjam_id` int NOT NULL,
  `anggota_id` int NOT NULL,
  `pickup_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `pickup_phone` varchar(25) COLLATE utf8mb4_general_ci NOT NULL,
  `pickup_address` text COLLATE utf8mb4_general_ci NOT NULL,
  `pickup_notes` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pickup_date` date NOT NULL,
  `jarak` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ongkir_est` int NOT NULL DEFAULT '0',
  `booking_no` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tracking_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kurir_status` enum('mencari_driver','driver_menuju','buku_diambil','dalam_perjalanan','sampai','dibatalkan') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'mencari_driver',
  `status` enum('diajukan','dalam_pengiriman','diterima','dibatalkan') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'diajukan',
  `hari_telat` int NOT NULL DEFAULT '0',
  `denda` int NOT NULL DEFAULT '0',
  `payment_method` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `payment_status` enum('tidak_perlu','belum_dipilih','menunggu_bayar','menunggu_verifikasi','lunas') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'tidak_perlu',
  `payment_proof` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `admin_note` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `received_at` datetime DEFAULT NULL,
  `courier_service` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `courier_ref` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ship_proof` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `shipped_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pinjam` (`pinjam_id`),
  KEY `idx_anggota` (`anggota_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

-- ---------- foreign key ----------
ALTER TABLE `pinjam`
  ADD CONSTRAINT `pinjam_ibfk_1` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pinjam_ibfk_2` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE CASCADE;

ALTER TABLE `pinjam_request`
  ADD CONSTRAINT `pinjam_request_ibfk_1` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pinjam_request_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
