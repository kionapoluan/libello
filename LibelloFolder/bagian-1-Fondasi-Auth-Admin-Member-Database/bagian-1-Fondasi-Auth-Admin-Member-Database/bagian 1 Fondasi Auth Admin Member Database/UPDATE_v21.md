# Update v21 — Perbaikan unggah bukti + Dashboard "Ruang Tamu" cozy

## 1. Unggah bukti (pembayaran denda & screenshot kurir) — diperbaiki
**Penyebab "tidak terkirim":**
- Foto/screenshot HP biasanya > 2 MB. Kode lama menolak > 2 MB, dan kalau file melebihi batas PHP
  (`upload_max_filesize` / `post_max_size`) request dibuang PHP → form **diam saja**, tanpa pesan.
- Pesan error lama menyesatkan ("Pilih file gambar terlebih dahulu") padahal masalahnya ukuran file.

**Perbaikan:**
- `includes/gosend.php` — `gosend_save_image()` baru: batas 5 MB, pesan error spesifik untuk tiap kode error PHP,
  cek folder bisa ditulis, format dicek dari isi file. Ditambah `gs_post_overflow_error()` untuk mendeteksi request yang dibuang PHP.
- `user/gosend_detail.php` — foto otomatis **dikecilkan di browser** (maks 1600px, JPEG) sebelum dikirim,
  ada preview + status "Mengirim…", cegah klik ganda, hasil aksi lewat redirect (refresh tidak kirim ulang),
  dan setiap kegagalan sekarang menampilkan pesan.
- `.htaccess` + `.user.ini` — naikkan `upload_max_filesize` 8M & `post_max_size` 12M
  (kalau hosting mengabaikan, kode tetap jalan karena foto sudah dikecilkan).
- `uploads/.htaccess` — blokir eksekusi PHP di folder upload.

**Kalau masih gagal di server kamu**, cek:
1. Folder `uploads/payment_proof/` ada & bisa ditulis (`chmod 775`, pemilik = user web server).
2. `php.ini`: `file_uploads = On`, `upload_tmp_dir` valid.
3. Nginx: tambahkan `client_max_body_size 12M;`.
Pesan error di halaman sekarang menyebutkan penyebab pastinya.

## 2. Dashboard user → Ruang Tamu cozy
- `index_user.php` ditulis ulang: ruang tamu interaktif (sofa, kursi, lampu berdiri, tanaman, karpet, meja kopi,
  jam dinding sungguhan, jendela, kucing, lampu hias).
- **Semua perabot bisa digeser** (mouse & sentuh; keyboard: fokus lalu tombol panah, Shift = lompat jauh).
  Posisi tersimpan per user (tabel `room_layout`) + cadangan di browser.
- Tombol: 🌙 Malam/☀️ Siang (otomatis malam setelah jam 18), 💡 Lampu (atau klik lampunya), ↺ Susun ulang.
- Klik kucing = dielus. Klik tumpukan buku di meja samping = buka My Loans.
- **Top 10 Best Seller**: rak buku besar di ruangan (klik sampul → detail + ajukan pinjam) + daftar peringkat
  lengkap dengan bar jumlah peminjaman di bawahnya. Dihitung dari tabel `pinjam` (`includes/best_seller.php`
  sebelumnya memakai tabel `borrow`/`book` yang tidak ada → sudah diperbaiki).
- Bug lama ikut diperbaiki: `user/mark_announcement_read.php` tidak ada, sehingga "Mark as read" di popup pengumuman gagal.

## 3. Tema perpustakaan cozy (seluruh halaman user)
`includes/header_user.php` & `includes/footer.php`: palet kayu walnut, kuningan, kertas krem, hijau sage;
sidebar "rak kayu", top bar kertas, kartu & form bernuansa kertas. Nama variabel warna lama dipertahankan,
jadi semua halaman user (Bookshelf, My Loans, Borrow Request, dst.) ikut berubah otomatis.
Sisi admin belum diubah.

## 4. Database
- **Database baru:** import `perpus-6_full.sql` (sudah termasuk tabel `room_layout`).
- **Database lama:** jalankan `migration_v21.sql` (aman diulang). Aplikasi juga membuat tabel ini otomatis.
- Catatan: nama database di dump adalah `perpus-6`, sedangkan `.env.php` memakai `perpus-6_full`.
  Samakan salah satunya (ubah `DB_NAME` di `.env.php` sesuai nama database kamu).

## File baru / berubah
Baru: `includes/room.php`, `user/room_layout_api.php`, `user/mark_announcement_read.php`, `migration_v21.sql`,
`.htaccess`, `.user.ini`, `uploads/.htaccess`, `UPDATE_v21.md`.
Berubah: `index_user.php`, `includes/header_user.php`, `includes/footer.php`, `includes/best_seller.php`,
`includes/gosend.php`, `user/gosend_detail.php`, `perpus-6_full.sql`.
