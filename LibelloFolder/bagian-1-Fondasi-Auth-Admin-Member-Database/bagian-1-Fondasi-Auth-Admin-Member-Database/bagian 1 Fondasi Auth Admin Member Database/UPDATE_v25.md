# Update v25 — perbaikan Add Buku, Pengumuman, Register, form Pinjam + fitur Sinopsis

## Yang diperbaiki
1. **Form Borrow Book Request** (`user/pinjam_request.php`)
   - Setelah submit, user **dikembalikan ke form Borrow Book Request** (Post/Redirect/Get, refresh tidak kirim ulang).
   - Muncul banner hijau: buku sudah terkirim dan **tinggal menunggu konfirmasi admin**; barisnya di "Riwayat Request Saya" menyala sebentar.
   - Buku yang sudah punya request "menunggu" ditandai & tidak bisa dipilih lagi; stok habis dicek sebelum insert.
2. **Admin → Add Book** (`buku/add.php`, `buku/edit.php`)
   - Penyebab umum "tidak masuk data": error tersembunyi / kolom `sinopsis` / `mb_substr` / tabel tanpa AUTO_INCREMENT.
   - Sekarang skema dicek otomatis, INSERT dibuat dinamis, dan **semua error tampil di layar** (termasuk error upload cover & file terlalu besar).
3. **Admin → Announcements** (`announcement_add.php`, `announcement_list.php`)
   - `ADD COLUMN IF NOT EXISTS` hanya jalan di MariaDB (di MySQL 8 error diam-diam) → diganti pengecekan lewat `information_schema`.
   - Koneksi DB sekarang `utf8mb4` (`db.php`) supaya pengumuman berisi emoji 📢 tidak ditolak.
   - Error upload foto / DB ditampilkan jelas.
4. **Register** (`register.php`)
   - Validasi lengkap (username, HP, email opsional, password min. 6), cek username/email di `users` **dan** `anggota`, pakai transaksi, error DB tampil.
   - Berhasil → diarahkan ke `login.php` dengan notifikasi sukses. Layout tidak lagi terpotong di layar kecil.
   - Trigger di DB baru memakai `INSERT IGNORE` agar tidak bentrok dengan insert manual ke `anggota`.
5. **Fitur Sinopsis (admin)**
   - Add Book & Edit Book punya kolom Synopsis (maks. 3000 karakter).
   - BARU: di daftar buku (`buku/index.php`) tiap kartu punya tombol **📖** (hijau = sudah ada sinopsis) → modal untuk menambah/mengubah sinopsis tanpa buka halaman Edit.
   - Sinopsis tampil ke user saat buku dibuka di Bookshelf.

## Database
Gunakan `libello_full.sql` (baru). Import ke database **kosong** (drop database `libello` lama dulu kalau mau bersih).
Untuk database lama: tidak wajib migrasi — aplikasi menambah kolom `buku.sinopsis` & memperbaiki AUTO_INCREMENT otomatis (butuh hak ALTER).

## File berubah
`db.php`, `includes/functions.php`, `includes/header_user.php`, `buku/add.php`, `buku/edit.php`, `buku/index.php`,
`announcement_add.php`, `announcement_list.php`, `user/announcements.php`, `user/pinjam_request.php`, `register.php`, `login.php`, `libello_full.sql`
