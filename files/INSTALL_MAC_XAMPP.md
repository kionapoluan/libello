# Install Libello di Mac (XAMPP)

1. Nyalakan **Apache** dan **MySQL** di XAMPP (Manager → Start).
2. Extract zip, taruh folder `Libello_13` di:
   `/Applications/XAMPP/xamppfiles/htdocs/`
3. Beri izin tulis folder upload (Terminal):
   ```
   chmod -R 777 /Applications/XAMPP/xamppfiles/htdocs/Libello_13/uploads
   ```
4. Buka `http://localhost/phpmyadmin` → **Import** → pilih `libello_full.sql` → Go.
   (Kalau database `libello` lama sudah ada, **Drop** dulu.)
5. Buka **http://localhost/Libello_13/cek_sistem.php** — semua harus ✅.
6. Buka **http://localhost/Libello_13/login.php**

> Alamat HARUS memakai nama folder: `localhost/Libello_13/...`.
> `localhost/fines.php` (tanpa nama folder) = Error 404.

Akun admin: `Kezia` / `kezia123` (juga Stephanie/stephanie123, Naila/naila123, Ahmad/ahmad123).
