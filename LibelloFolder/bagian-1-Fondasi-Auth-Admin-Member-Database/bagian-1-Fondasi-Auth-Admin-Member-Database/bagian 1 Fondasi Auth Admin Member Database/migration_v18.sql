-- Migration v18: Tabel denda
CREATE TABLE IF NOT EXISTS `denda` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pinjam_id` int NOT NULL,
  `jumlah_denda` decimal(10,2) NOT NULL,
  `status_bayar` enum('belum','lunas') DEFAULT 'belum',
  `tgl_bayar` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_pinjam` (`pinjam_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
