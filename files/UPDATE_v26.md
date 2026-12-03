# Update v26 — Bookshelf admin: tambah buku, cover, sinopsis

## Penyebab masalah
1. **"Gagal upload file."** — `rak_buku_api.php` memanggil `move_uploaded_file()` tanpa memeriksa izin folder.
   Di XAMPP Mac, Apache berjalan sebagai user `daemon`, sedangkan folder `uploads/covers` hasil extract
   biasanya hanya bisa ditulis oleh user Mac kamu → penyimpanan cover ditolak.
2. **Sinopsis tidak bisa diisi** — modal Add/Edit Book di Bookshelf admin (`rak_buku.php`) memang
   tidak punya kolom Synopsis, dan API-nya tidak menyimpan `sinopsis`.

## Yang diperbaiki
- `rak_buku_api.php` ditulis ulang: cek folder + izin tulis (pesan jelas beserta perintah `chmod`),
  pakai `save_uploaded_image()` (cek kode error upload, validasi gambar), simpan `sinopsis`
  saat Add & Edit, skema DB dicek otomatis, output JSON tidak lagi rusak oleh notice/warning PHP.
- `rak_buku.php`: ada kolom **Synopsis** di Add/Edit Book (maks. 3000 karakter), sinopsis tampil di
  jendela detail buku, modal tidak menutup saat gagal (isian tidak hilang), error server tampil jelas.
- `libello_full.sql`: database v26.

## WAJIB di Mac (sekali saja)
```
chmod -R 777 /Applications/XAMPP/xamppfiles/htdocs/Libello_13/uploads
```
Lalu buka `localhost/Libello_13/cek_sistem.php` — semua baris "Folder ... bisa ditulis" harus ✅.
