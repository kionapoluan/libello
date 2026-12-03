-- Migration v16
-- Tabel sudah_dibaca
CREATE TABLE IF NOT EXISTS `sudah_dibaca` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `anggota_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `tgl_selesai` date DEFAULT NULL,
  `rating` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_anggota_buku` (`anggota_id`,`buku_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel mau_dibaca
CREATE TABLE IF NOT EXISTS `mau_dibaca` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `anggota_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_anggota_buku` (`anggota_id`,`buku_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Pastikan kolom announcements lengkap
ALTER TABLE `announcements`
  ADD COLUMN IF NOT EXISTS `judul` varchar(200) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `isi` text DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `reminder_date` date DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `anggota_id` int(11) DEFAULT NULL;
