-- ============================================================
-- Migration v19 - Pengembalian via GoSend + rating/ulasan buku
-- Opsional: aplikasi membuat tabel ini otomatis saat halaman
-- terkait dibuka (CREATE TABLE IF NOT EXISTS). Jalankan file ini
-- kalau ingin membuatnya manual lebih dulu.
-- ============================================================

CREATE TABLE IF NOT EXISTS `gosend_return` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `pinjam_id` INT NOT NULL,
  `anggota_id` INT NOT NULL,
  `pickup_name` VARCHAR(100) NOT NULL,
  `pickup_phone` VARCHAR(25) NOT NULL,
  `pickup_address` TEXT NOT NULL,
  `pickup_notes` VARCHAR(255) DEFAULT NULL,
  `pickup_date` DATE NOT NULL,
  `jarak` VARCHAR(20) DEFAULT NULL,
  `ongkir_est` INT NOT NULL DEFAULT 0,
  `booking_no` VARCHAR(50) DEFAULT NULL,
  `tracking_url` VARCHAR(255) DEFAULT NULL,
  `kurir_status` ENUM('mencari_driver','driver_menuju','buku_diambil','dalam_perjalanan','sampai','dibatalkan') NOT NULL DEFAULT 'mencari_driver',
  `status` ENUM('diajukan','dalam_pengiriman','diterima','dibatalkan') NOT NULL DEFAULT 'diajukan',
  `hari_telat` INT NOT NULL DEFAULT 0,
  `denda` INT NOT NULL DEFAULT 0,
  `payment_method` VARCHAR(20) DEFAULT NULL,
  `payment_status` ENUM('tidak_perlu','belum_dipilih','menunggu_bayar','menunggu_verifikasi','lunas') NOT NULL DEFAULT 'tidak_perlu',
  `payment_proof` VARCHAR(255) DEFAULT NULL,
  `paid_at` DATETIME DEFAULT NULL,
  `admin_note` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `received_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pinjam` (`pinjam_id`),
  KEY `idx_anggota` (`anggota_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Tabel `reviews` & `denda` sudah ada di database; tidak ada perubahan skema.
