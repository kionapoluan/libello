# Update v27 — Hewan naik sofa, mainan & tidur, lukisan Van Gogh

Tidak ada perubahan database (tidak perlu migrasi). Cukup timpa file lalu refresh dashboard user.

## 1. Hewan melompat / naik ke sofa
- Hewan berjalan ke depan sofa (atau kursi santai), **melompat** dengan lintasan melengkung, lalu duduk/tidur di dudukan.
- Cara memicunya: **arahkan kursor ke sofa** (hewan yang mengikuti kursor ikut naik), **klik sofa**, tombol **🛋️ Naik sofa**, atau tombol **🛋️ Sofa** di kartu tiap hewan. Hewan juga kadang naik sendiri.
- Sofa menampung 3 hewan, kursi santai 1. Kalau sofa digeser/dibalik/diubah ukurannya, hewan di atasnya ikut. Hewan turun sendiri setelah beberapa detik, atau saat kursor menjauh.

## 2. Mainan
- Tombol **🧸 Mainan** membuka panel: bola wol, bola karet, tulang, tikus mainan, bebek karet (maks. 6 mainan), plus mangkuk & kasur (maks. 2 masing-masing).
- Klik mainan → hewan terdekat berlari dan memainkannya. Tombol **🎾 Main** di kartu hewan sekarang memakai mainan terdekat (dan tetap menambah "senang").

## 3. Tidur
- Tombol **😴 Tidur** (semua hewan) dan **😴 Tidur** di kartu tiap hewan. Hewan tidur di **kasur**; kalau belum ada kasur, ia naik ke sofa dan tidur di sana. Klik kasur juga menidurkan hewan terdekat.
- Tidur menambah "senang" (+12) dan mengurangi "kenyang" sedikit (−3), cooldown 30 detik (disimpan di sesi, tanpa kolom DB baru). Hewan terlalu lapar (<10) tidak mau tidur.

## 4. Lukisan Van Gogh
- Dua lukisan di dinding kini **Bunga Matahari** dan **Malam Berbintang**. Sentuh/klik → muncul jendela penjelasan (judul, tahun, lokasi, museum, penjelasan, fakta menarik).
- Di mode ✏️ Dekorasi tersedia 4 lukisan lain: Bunga Almond, Teras Kafe di Malam Hari, Ladang Gandum dengan Burung Gagak, Kamar Tidur di Arles.
- Gambarnya adalah ilustrasi SVG sederhana bergaya Van Gogh (bukan reproduksi asli). Mau pakai foto asli? Taruh gambar di folder proyek dan ganti isi `PAINT[...].art` di `index_user.php` dengan tag `<image>`.

## File yang berubah
`index_user.php`, `user/pet_api.php` (aksi `sleep`), `user/room_layout_api.php` (tipe dekorasi baru), `includes/pets.php` (`PET_COOLDOWN_SLEEP`).
