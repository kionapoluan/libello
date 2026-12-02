-- ======================================================
-- 04 - Anggota
-- Tabel pendukung halaman anggota: favorit_buku
-- Butuh dijalankan SETELAH: 01, 02, 03
-- Tinggal Import file ini di phpMyAdmin (bisa diulang di DB kosong).
-- ======================================================
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `libello` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `libello`;

-- ---------- tabel `favorit_buku` ----------
CREATE TABLE `favorit_buku` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `buku_id` int NOT NULL,
  `urutan` int DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `favorit_buku` (`id`, `user_id`, `buku_id`, `urutan`, `created_at`) VALUES
(11, 4, 67, 1, '2026-04-09 12:42:16'),
(12, 4, 22, 2, '2026-04-09 12:42:16'),
(13, 4, 28, 3, '2026-04-09 12:42:16'),
(14, 4, 83, 4, '2026-04-09 12:42:16'),
(15, 4, 52, 5, '2026-04-09 12:42:16'),
(21, 6, 104, 1, '2026-04-11 15:26:34'),
(22, 6, 111, 2, '2026-04-11 15:26:34'),
(23, 6, 26, 3, '2026-04-11 15:26:34'),
(24, 6, 108, 4, '2026-04-11 15:26:34'),
(25, 6, 109, 5, '2026-04-11 15:26:34');

-- --------------------------------------------------------

ALTER TABLE `favorit_buku`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_buku` (`user_id`,`buku_id`),
  ADD KEY `buku_id` (`buku_id`);

ALTER TABLE `favorit_buku`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

-- ---------- foreign key ----------
ALTER TABLE `favorit_buku`
  ADD CONSTRAINT `favorit_buku_ibfk_1` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE;
