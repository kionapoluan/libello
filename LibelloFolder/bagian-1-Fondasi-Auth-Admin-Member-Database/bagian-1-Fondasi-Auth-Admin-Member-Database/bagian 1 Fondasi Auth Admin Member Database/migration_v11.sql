-- Tabel buku favorit user (max 5)
CREATE TABLE IF NOT EXISTS `favorit_buku` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `urutan` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_buku` (`user_id`, `buku_id`),
  FOREIGN KEY (`buku_id`) REFERENCES `buku`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tambah kolom bio ke users
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `bio` text DEFAULT NULL;

-- Tabel request pinjam (perlu konfirmasi admin)
CREATE TABLE IF NOT EXISTS `pinjam_request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `tgl_request` date NOT NULL,
  `tgl_kembali_rencana` date DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak') DEFAULT 'menunggu',
  `admin_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`buku_id`) REFERENCES `buku`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tambah kolom untuk laporan buku rusak dari user
ALTER TABLE `damaged_books` ADD COLUMN IF NOT EXISTS `dilaporkan_oleh` INT DEFAULT NULL;
ALTER TABLE `damaged_books` ADD COLUMN IF NOT EXISTS `status` VARCHAR(20) DEFAULT 'pending';
ALTER TABLE `damaged_books` MODIFY COLUMN `keterangan` TEXT DEFAULT NULL;
ALTER TABLE `damaged_books` MODIFY COLUMN `tgl_lapor` DATE DEFAULT NULL;
