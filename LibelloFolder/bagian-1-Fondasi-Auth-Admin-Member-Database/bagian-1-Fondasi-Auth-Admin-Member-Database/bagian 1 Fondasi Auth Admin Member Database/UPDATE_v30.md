# Update v30 — My Profile dirombak total

**Foto profil & banner**
- Foto profil: pilih foto → crop bulat (geser + zoom) → tersimpan. Tampil juga di top bar semua halaman user.
- Banner: upload foto sendiri (otomatis dikecilkan), **geser naik/turun untuk atur posisi**, atau pilih salah satu dari 8 gaya bawaan (ada siluet punggung buku).
- Frame avatar (6 buah) yang terbuka sesuai level pembaca; Aurora & Legend beranimasi.

**Fitur baru di profil**
- Level & XP pembaca (10 level, dihitung dari data yang sudah ada: buku dipinjam/selesai, ulasan, favorit, hewan, hari kunjungan).
- 17 badge otomatis + bisa **pin maksimal 3** di bawah namamu.
- Target baca tahunan (cincin progres + tempo buku/bulan), bisa diatur di tab About me.
- Reading rhythm: heatmap aktivitas 6 bulan + streak harian.
- Reader type: tipe pembaca otomatis dari genre favoritmu + grafik genre.
- On my desk: buku yang sedang dipinjam + hitung mundur jatuh tempo.
- Status (emoji + teks), bio, dan kutipan favorit.
- Library card: kartu anggota dengan barcode (Code 39), bisa dibalik dan disimpan sebagai gambar PNG.
- Pet corner: hewan di Ruang Tamu tampil di profil.
- Tab Favorites: pratinjau cover + cegah buku dobel.

**File**
- Baru: `includes/profile.php`, `user/profile_api.php`, `migration_v30.sql`, folder `uploads/profile/`
- Diubah: `user/profile.php`, `includes/header_user.php` (avatar top bar), `libello_full.sql` (kolom baru di `users`)
- Kolom baru di tabel `users` dibuat **otomatis** saat My Profile dibuka (tidak wajib migrasi). Pastikan folder `uploads/profile/` bisa ditulis server.
