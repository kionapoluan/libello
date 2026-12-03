-- ============================================================
-- Migration v17 - Libello Team
-- Jalankan file ini SEKALI di phpMyAdmin / HeidiSQL / MySQL
-- ============================================================

-- 1. Kolom foto di announcements (fix error "Unknown column 'foto'")
ALTER TABLE `announcements`
  ADD COLUMN IF NOT EXISTS `judul` VARCHAR(200) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `isi` TEXT DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `foto` VARCHAR(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `reminder_date` DATE DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `anggota_id` INT DEFAULT NULL;

-- 2. Tabel login_history (auto-record semua login admin & user)
CREATE TABLE IF NOT EXISTS `login_history` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11) DEFAULT NULL,
  `username`    VARCHAR(100) NOT NULL,
  `role`        VARCHAR(20) DEFAULT 'user',
  `login_time`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  `ip_address`  VARCHAR(50) DEFAULT NULL,
  `user_agent`  TEXT DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tambah kolom jika sudah ada tapi belum lengkap
ALTER TABLE `login_history`
  ADD COLUMN IF NOT EXISTS `user_agent` TEXT DEFAULT NULL;

-- 3. Tabel ann_read_log (tracking pengumuman sudah dibaca user)
CREATE TABLE IF NOT EXISTS `ann_read_log` (
  `id`               INT(11) NOT NULL AUTO_INCREMENT,
  `user_id`          INT(11) NOT NULL,
  `announcement_id`  INT(11) NOT NULL,
  `read_at`          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_ann` (`user_id`, `announcement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
