# Update v23 — Hewan tumbuh dari membaca, ikuti kursor, ruang tamu lebih interaktif

## 1. Hewan bertumbuh tiap membaca / meminjam buku (maks. Level 10)
- **Level dihitung dari progres membaca**, bukan lagi XP:
  `buku unik yang pernah DIPINJAM (tabel pinjam) ATAU ditandai SUDAH DIBACA (tabel sudah_dibaca)  ÷  total buku di rak (tabel buku)`.
- **Level 10 hanya tercapai kalau SEMUA buku di rak sudah dibaca/dipinjam.** Selama masih ada satu buku tersisa, level paling tinggi 9.
  Rumus: `level = 1 + floor(9 × dibaca / total)`; semua selesai → 10.
- **Ukuran tubuh ikut membesar mulus** (0,65× → 1,25×), jadi tiap 1 buku terasa bedanya walau levelnya belum naik.
  Tahap: Bayi (Lv 1–2) → Anak (3–4) → Remaja (5–7) → Dewasa (8–9) → **Legenda 👑 (Lv 10)**.
- Dashboard menampilkan kotak **🌱 Pertumbuhan** (pip level, bar, "baca/pinjam N buku lagi → Level X"), label `Nama · Lv N` di atas hewan,
  dan perayaan (⭐ + animasi membesar) saat naik level — baik saat dashboard dibuka maupun saat tab kembali aktif (cek ulang tiap 60 dtk).
- Semua hewan milik satu user berbagi progres yang sama. Makan / main / elus tetap mengubah Kenyang & Senang, tapi **tidak** mengubah level.
- **Tidak perlu migrasi database** (tabel `pets` tidak berubah; kolom `xp` dibiarkan, tidak dipakai).

## 2. Hewan mengikuti kursor
- Selama kursor ada di dalam ruang tamu, hewan berlari menghampirinya, berhenti di jarak tertentu (tidak menutupi kursor), menoleh, dan sesekali bersuara 💕.
- Kursor di dinding → hewan berkumpul di lantai tepat di bawahnya. Di layar sentuh: **ketuk** ruangan, hewan datang ke titik itu.
- Berhenti mengikuti kalau: kursor keluar ruangan / diam > 12 dtk, sedang **mode ✏️ Dekorasi**, sedang menyeret benda, atau tombol **🐾 Ikuti kursor** dimatikan
  (pilihan tersimpan di browser). Hewan yang sedang tidur hanya bangun kalau kursor mendekat. Hormati `prefers-reduced-motion`.

## 3. Ruang tamu: sentuh benda → ada reaksinya
Fitur geser & dekorasi lama **tidak diubah**. Yang baru:
- **Jendela**: klik → tirai berkibar, burung/burung hantu/tetes hujan lewat, tanaman ikut bergoyang.
- **Lukisan**: klik → berayun + celetukan. **Karpet**: ditepuk → debu 💨 dan hewan ikut rebahan di karpet.
- **Meja kopi**: klik → seruput teh, uap menguat. **Kasur hewan**: klik → hewan terdekat tidur di sana.
- **Lampu hias** (tali di atas): klik bolanya → berkedip warna-warni 5 detik. **Buku di rak Top 10**: ditarik keluar dulu sebelum detail terbuka.
- **Lampu berdiri / jam / sofa / kursi / tanaman / vas / tumpukan buku**: bergoyang/memantul + efek (🍃 🌸 💨) dan celetukan acak.
- **Meja samping** (My Loans): memantul dulu baru pindah halaman. Semua benda terangkat sedikit saat disentuh; klik menampilkan riak ✨.

## File
Berubah: `index_user.php`, `includes/pets.php`, `user/pet_api.php`
Baru: `UPDATE_v23.md`
