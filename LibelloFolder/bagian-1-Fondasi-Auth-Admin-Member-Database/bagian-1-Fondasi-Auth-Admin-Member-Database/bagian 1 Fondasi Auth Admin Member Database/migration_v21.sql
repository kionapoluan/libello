-- ============================================================
-- Migration v21
--  1) Dashboard "Ruang Tamu" yang bisa digeser: simpan posisi perabot per user.
--  2) Pastikan tabel pendukung upload bukti sudah lengkap.
-- Aman dijalankan berulang kali. Aplikasi juga membuat tabel ini otomatis.
-- ============================================================
CREATE TABLE IF NOT EXISTS `room_layout` (
  `user_id` INT NOT NULL,
  `layout` TEXT NOT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
