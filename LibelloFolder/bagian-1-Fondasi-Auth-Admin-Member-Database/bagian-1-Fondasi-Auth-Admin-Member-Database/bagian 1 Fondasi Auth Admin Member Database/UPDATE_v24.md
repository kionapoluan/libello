# Update v24 — Buku di rak terbuka, tampilkan sinopsis

## Yang baru
- Klik buku di **Bookshelf** → buku ditarik keluar, lalu **sampulnya berayun terbuka** (3D). Halaman kanan menampilkan **sinopsis** (bisa di-scroll), halaman kiri menampilkan judul, penulis, tahun, dan genre.
- Tombol **📖 Buka buku / 📕 Tutup buku** (atau klik/Enter pada bukunya) untuk membuka-tutup lagi. Mendukung layar sentuh & `prefers-reduced-motion`.
- Admin: form **Add Book** dan **Edit Book** punya kolom **Synopsis** (maks. 3000 karakter).
- Buku yang sinopsisnya kosong menampilkan "Sinopsis belum tersedia untuk buku ini."

## Database
Jalankan `migration_v24.sql` (menambah kolom `buku.sinopsis` + contoh sinopsis untuk beberapa buku).
Kalau lupa, form admin akan menambah kolomnya otomatis (butuh hak ALTER).

## File
Berubah: `user/rak_buku.php`, `buku/add.php`, `buku/edit.php`, `includes/functions.php`
Baru: `migration_v24.sql`, `UPDATE_v24.md`
