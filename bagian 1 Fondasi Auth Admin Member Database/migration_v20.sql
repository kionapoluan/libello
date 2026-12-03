-- ============================================================
-- Migration v20
--  1) Pengembalian via GoSend / GrabExpress: USER memesan kurir sendiri,
--     admin hanya konfirmasi uang denda masuk + buku sampai.
--     Pembayaran denda "Tunai di perpustakaan" DIHAPUS.
--  2) Perbaikan rating & ulasan (reviews) + penanda "sudah dibaca".
--
-- Aman dijalankan berulang kali (idempotent). Aplikasi juga menjalankan
-- perubahan yang sama otomatis saat halaman terkait dibuka.
-- ============================================================

-- ---------- 1) gosend_return: kolom baru ----------
SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `gosend_return` ADD COLUMN `courier_service` VARCHAR(20) DEFAULT NULL',
  'SELECT 1')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gosend_return' AND COLUMN_NAME = 'courier_service');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `gosend_return` ADD COLUMN `courier_ref` VARCHAR(255) DEFAULT NULL',
  'SELECT 1')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gosend_return' AND COLUMN_NAME = 'courier_ref');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `gosend_return` ADD COLUMN `ship_proof` VARCHAR(255) DEFAULT NULL',
  'SELECT 1')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gosend_return' AND COLUMN_NAME = 'ship_proof');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `gosend_return` ADD COLUMN `shipped_at` DATETIME DEFAULT NULL',
  'SELECT 1')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gosend_return' AND COLUMN_NAME = 'shipped_at');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Data lama: layanan default GoSend; pembayaran tunai diminta pilih metode lain
UPDATE `gosend_return` SET `courier_service` = 'gosend' WHERE `courier_service` IS NULL;
UPDATE `gosend_return` SET `payment_method` = NULL, `payment_status` = 'belum_dipilih'
 WHERE `payment_method` = 'tunai' AND `payment_status` = 'menunggu_bayar';

-- ---------- 2) rating, ulasan & penanda sudah dibaca ----------
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `buku_id` int DEFAULT NULL,
  `rating` int DEFAULT NULL,
  `komentar` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `buku_id` (`buku_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sudah_dibaca` (
  `id` int NOT NULL AUTO_INCREMENT,
  `anggota_id` int NOT NULL,
  `buku_id` int NOT NULL,
  `tgl_selesai` date DEFAULT NULL,
  `rating` tinyint DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_anggota_buku` (`anggota_id`,`buku_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mau_dibaca` (
  `id` int NOT NULL AUTO_INCREMENT,
  `anggota_id` int NOT NULL,
  `buku_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_anggota_buku` (`anggota_id`,`buku_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Pastikan kolom id benar-benar AUTO_INCREMENT (penyebab ulasan gagal tersimpan
-- kalau tabel di-import tanpa AUTO_INCREMENT)
SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `reviews` MODIFY `id` INT NOT NULL AUTO_INCREMENT',
  'SELECT 1')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'reviews' AND COLUMN_NAME = 'id'
    AND EXTRA NOT LIKE '%auto_increment%');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `sudah_dibaca` MODIFY `id` INT NOT NULL AUTO_INCREMENT',
  'SELECT 1')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'sudah_dibaca' AND COLUMN_NAME = 'id'
    AND EXTRA NOT LIKE '%auto_increment%');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `mau_dibaca` MODIFY `id` INT NOT NULL AUTO_INCREMENT',
  'SELECT 1')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mau_dibaca' AND COLUMN_NAME = 'id'
    AND EXTRA NOT LIKE '%auto_increment%');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Backfill penanda: semua buku yang sudah pernah dikembalikan dianggap SUDAH DIBACA
INSERT IGNORE INTO `sudah_dibaca` (`anggota_id`, `buku_id`, `tgl_selesai`)
SELECT p.`anggota_id`, p.`buku_id`, MAX(p.`tgl_kembali`)
FROM `pinjam` p
WHERE p.`status` = 'dikembalikan'
GROUP BY p.`anggota_id`, p.`buku_id`;

-- Buku yang sudah dibaca tidak perlu lagi ada di daftar "mau dibaca"
DELETE md FROM `mau_dibaca` md
JOIN `sudah_dibaca` sd ON sd.`anggota_id` = md.`anggota_id` AND sd.`buku_id` = md.`buku_id`;
