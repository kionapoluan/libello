# Update v22 — Ruang Tamu interaktif + Hewan Peliharaan

## Yang berubah di dashboard user (`index_user.php`)
- **Dihapus:** daftar "🏆 Top 10 Best Seller" (kartu peringkat + bar) dan "🗄️ Rak Buku Perpustakaan" (punggung buku) di bawah ruang tamu.
- **Tetap ada:** rak buku Top 10 *di dalam* ruangan sebagai perabot (klik sampul → detail + ajukan pinjam).
- **Ruang tamu lebih interaktif:**
  - Semua benda bisa digeser (mouse, sentuh, atau keyboard: fokus + tombol panah, Shift = lompat jauh).
  - **✏️ Dekorasi** (mode edit): tambah 8 jenis dekorasi (tanaman, bantal, tumpukan buku, vas, lukisan, bola wol, mangkuk makan, kasur hewan),
    lalu klik benda → ➖➕ ukuran, ↔️ balik, ↺ normal, 🗑️ hapus (atau tombol Delete). Ukuran & balik juga berlaku untuk perabot bawaan.
  - **🌧️ Hujan** di jendela, 🌙 Malam/☀️ Siang, 💡 Lampu, ↺ Susun ulang.
  - Klik jam = lihat jam, klik sofa/kursi/bantal = memantul, klik tanaman = bergoyang.
  - Semua tersimpan per user (server + cadangan di browser).
- **🐾 Hewan peliharaan** (maks. 3 per user): kucing, anjing, kelinci, hamster, burung × 3 warna.
  - Berkeliaran sendiri, tidur, bersuara; bisa diseret ke mana saja.
  - Tombol 🍖 Makan, 🎾 Main, 💗 Elus (atau klik hewannya), ✏️ ganti nama, 🏠 lepas.
  - Kondisi **Kenyang** & **Senang** turun seiring waktu (3 & 2,5 poin/jam, dihitung di server), ada XP & level. Hewan tidak pernah mati.
  - Benda dekorasi dipakai hewan: **mangkuk** (menghampiri saat makan), **bola wol** (ditendang saat main), **kasur** (tidur di sana).

## File
Baru: `includes/pets.php`, `user/pet_api.php`, `migration_v22.sql`, `UPDATE_v22.md`
Berubah: `index_user.php`, `user/room_layout_api.php`, `perpus-6_full.sql`

## Database
- **Database baru:** import `perpus-6_full.sql` (otomatis membuat database `perpus-6_full` = `DB_NAME` di `.env.php`).
- **Database lama:** jalankan `migration_v22.sql` (aman diulang). Tabel juga dibuat otomatis saat dashboard dibuka.
- **Perbaikan error import XAMPP/MariaDB:** `Unknown collation: 'utf8mb4_0900_ai_ci'` → collation diganti ke `utf8mb4_general_ci`
  (2 tabel: `ann_read_log` dan `denda`). Dump ini sudah dites import di MariaDB 10.11.

## Keamanan
API hewan memakai token CSRF, semua query berparameter, nama hewan dibersihkan dari HTML, dan hanya pemilik yang bisa mengubah hewannya.
