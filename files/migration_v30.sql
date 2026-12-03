-- Migration v30 — My Profile baru (foto profil, banner, frame, status, quote, target baca, badge pin)
-- OPSIONAL: aplikasi menambah kolom ini otomatis saat halaman My Profile dibuka.
-- Jalankan manual hanya kalau mau; kalau muncul "Duplicate column name", abaikan error itu.

ALTER TABLE `users`
  ADD COLUMN `avatar` varchar(255) NULL,
  ADD COLUMN `banner` varchar(255) NULL,
  ADD COLUMN `banner_preset` varchar(20) NOT NULL DEFAULT 'library',
  ADD COLUMN `banner_pos` tinyint unsigned NOT NULL DEFAULT 50,
  ADD COLUMN `avatar_frame` varchar(20) NOT NULL DEFAULT 'classic',
  ADD COLUMN `status_emoji` varchar(16) NULL,
  ADD COLUMN `status_text` varchar(80) NULL,
  ADD COLUMN `fav_quote` varchar(220) NULL,
  ADD COLUMN `quote_by` varchar(60) NULL,
  ADD COLUMN `reading_goal` smallint unsigned NOT NULL DEFAULT 12,
  ADD COLUMN `pinned_badges` varchar(80) NULL;
