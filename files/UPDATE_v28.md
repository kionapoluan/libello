# Update v28 — Mainan khusus hewan + interaksi nyata (dashboard Ruang Tamu)

Mainan sekarang disesuaikan per jenis hewan:

| Hewan | Mainan yang cocok | Cara mainnya |
|---|---|---|
| 🐱 Kucing | Bola wol, tikus mainan, bola karet | Menepuk mainan → menggelinding → dikejar lagi (3x); tikus digigit & dibawa |
| 🐶 Anjing | Bola karet, tulang, bebek karet | Menggigit & membawa ke tempat lain; tulang dikunyah dulu; bebek berbunyi "squeak" |
| 🐰 Kelinci | Wortel (baru), bola karet | Wortel digigit 3x sampai memendek, lalu tumbuh lagi; bola ditepuk |
| 🐹 Hamster | Roda (baru), wortel | Masuk roda & berlari (roda berputar); wortel dibawa lalu dikunyah |
| 🦜 Burung | Lonceng (baru), bola wol | Melompat & mematuk lonceng (berayun + "ting!"); bola wol dipatuk |

- Klik mainan → hewan **yang cocok** & terdekat yang datang. Kalau tak ada yang cocok: muncul "only for 🐱🐶 🙅".
- Tombol 🎾 Play & gerak acak hewan juga hanya memilih mainan yang cocok.
- Panel 🧸 Toys menampilkan ikon hewan yang cocok; mainan yang tak cocok dengan hewanmu tampil redup.
- File berubah: `index_user.php`, `user/room_layout_api.php` (tipe mainan baru). **Tidak perlu migrasi DB** (`libello_full.sql` tidak berubah).
