-- ============================================================
-- Migration v22  (untuk database LAMA — database baru cukup import perpus-6_full.sql)
--  1) Tabel `pets`: hewan peliharaan di Ruang Tamu dashboard user.
--  2) Tabel `room_layout` (v21) dipastikan ada; layout kini juga menyimpan dekorasi tambahan & mode hujan
--     (disimpan sebagai JSON di kolom `layout`, tidak butuh perubahan kolom).
-- Aman dijalankan berulang kali. Aplikasi juga membuat tabel ini otomatis saat dashboard dibuka.
-- ============================================================
CREATE TABLE IF NOT EXISTS `room_layout` (
  `user_id` INT NOT NULL,
  `layout` TEXT NOT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pets` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `nama` VARCHAR(30) NOT NULL,
  `jenis` ENUM('kucing','anjing','kelinci','hamster','burung') NOT NULL DEFAULT 'kucing',
  `warna` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `kenyang` TINYINT UNSIGNED NOT NULL DEFAULT 80,
  `senang` TINYINT UNSIGNED NOT NULL DEFAULT 80,
  `xp` INT UNSIGNED NOT NULL DEFAULT 0,
  `stat_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_fed` TIMESTAMP NULL DEFAULT NULL,
  `last_played` TIMESTAMP NULL DEFAULT NULL,
  `last_pet` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pets_user` (`user_id`),
  CONSTRAINT `fk_pets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
