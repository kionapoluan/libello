# Pengembalian via GoSend / GrabExpress + Rating & Ulasan (v20)

## Yang berubah di versi ini
1. **Pembayaran denda tunai di perpustakaan dihapus.** Metode yang tersedia: QRIS, transfer BCA/BRI/Mandiri, GoPay, DANA.
2. **GoSend / Grab dipesan oleh USER sendiri** lewat aplikasi Gojek / Grab (bukan lagi dari admin / simulasi).
   Admin hanya mengonfirmasi **uang denda sudah masuk** dan **buku sudah sampai** di perpustakaan.
3. **Rating & ulasan diperbaiki** (lihat bagian bawah) dan ada **penanda "sudah dibaca"**.
4. Database diperbarui (`migration_v20.sql` + `perpus-6_full.sql`).

## Cara pasang
1. Timpa file project dengan isi zip ini.
2. Jalankan `migration_v20.sql` di database yang sudah ada (aman diulang), **atau** import ulang `perpus-6_full.sql` untuk database baru.
   Kalau lupa menjalankan migrasi, aplikasi menjalankan perubahan yang sama otomatis saat halaman dibuka.
3. Ubah alamat perpustakaan & rekening di `includes/gosend.php` (atau `define()` ulang di `.env.php`):
   `LIB_NAME`, `LIB_ADDRESS`, `LIB_PHONE`, dan nomor rekening/e-wallet di `gosend_payment_methods()`.
4. Taruh gambar QRIS statis di `uploads/payment/qris.png` (jpg/webp juga bisa).

## Alur user
My Loans → **Kembalikan via GoSend / Grab** → pilih kurir, isi data pengirim & rencana tanggal kirim → **Ajukan Pengembalian**.
- User **memesan sendiri** GoSend / GrabExpress di aplikasinya, tujuan = alamat perpustakaan (ada tombol salin alamat & Google Maps).
- Setelah buku dijemput kurir, user isi **no. pesanan / link lacak** (dan/atau screenshot) → **Buku sudah dikirim**.
- Kalau terlambat: denda dihitung sampai tanggal kirim (Rp 10.000/hari) → bayar via QRIS / bank / e-wallet → unggah bukti.

## Alur admin (menu "GoSend / Grab Returns")
1. **Uang denda sudah masuk** → klik konfirmasi (atau tolak bukti bila tidak sesuai).
2. **Buku sudah diterima** → peminjaman selesai, stok +1, buku otomatis ditandai *sudah dibaca* oleh anggota.
   Tombol ini baru aktif setelah denda (jika ada) dikonfirmasi masuk.

## Rating, ulasan & penanda "sudah dibaca"
- Klik buku di **Bookshelf** → detail menampilkan rata-rata bintang, distribusi, ulasan, dan penanda:
  ✅ *Sudah kamu baca*, 📖/📚 *Pernah / sedang kamu pinjam*, 📌 *Mau dibaca*.
- Di rak, buku yang sudah dibaca bertanda **✓ hijau**, yang pernah dipinjam bertanda **📖**.
- Tombol **"Tandai sudah kubaca"** ada di detail buku. Hanya anggota yang pernah meminjam *atau* menandai sudah dibaca yang bisa memberi ulasan.
- Buku yang dikembalikan (via GoSend/Grab maupun lewat admin) otomatis ditandai sudah dibaca. Di **My Loans** muncul label ✅ *Sudah dibaca*.

### Penyebab ulasan sebelumnya gagal terkirim & perbaikannya
- Tabel `reviews` di dump lama dibuat tanpa `ENGINE` & kolom `id` tanpa AUTO_INCREMENT saat dibuat → aplikasi sekarang
  memeriksa & memperbaikinya otomatis (`reviews_ensure_schema()` di `includes/functions.php`).
- Respons API bisa rusak oleh warning PHP → sekarang selalu JSON bersih; pesan error asli ditampilkan, bukan "gagal terhubung".
- User yang belum pernah meminjam tidak tahu cara membuka form → sekarang ada tombol "Tandai sudah kubaca".
