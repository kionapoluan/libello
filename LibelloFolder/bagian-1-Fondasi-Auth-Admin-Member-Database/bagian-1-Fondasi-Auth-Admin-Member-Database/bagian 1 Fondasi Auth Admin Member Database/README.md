# Library Management System - Setup Guide

## Quick Start (Development)

### 1. Database Setup
```bash
# Import database
mysql -u root -p < database.sql
```

### 2. Environment Configuration
```bash
# File already created: .env.php
# Update credentials if needed
nano .env.php
```

### 3. Start Server (Laragon)
- Open Laragon
- Start Apache + MySQL
- Visit: `http://localhost/perpustakaan/`

### 4. Admin Login
- URL: `http://localhost/perpustakaan/login_admin.php`
- Default credentials: (check database.sql)

### 5. User Login
- URL: `http://localhost/perpustakaan/login_user.php`
- Register or use seeded credentials

---

## Production Deployment

**⚠️ IMPORTANT: Read [DEPLOYMENT.md](DEPLOYMENT.md) before going live!**

### Key Security Steps:

1. **Create `.env.php` on server:**
   ```bash
   cp .env.example .env.php
   nano .env.php  # Add production credentials
   chmod 600 .env.php
   ```

2. **Use production database user:**
   - Do NOT use root account
   - Create dedicated DB user with limited permissions

3. **Disable debug mode:**
   - In `.env.php`: `define('APP_DEBUG', false);`

4. **Git ignore sensitive files:**
   - `.env.php` already in `.gitignore`
   - Never commit real credentials

---

## Project Structure

```
perpustakaan/
├── .env.php              ← Database credentials (local, NOT in git)
├── .env.example          ← Template for .env.php
├── .gitignore            ← Excludes .env.php from git
├── db.php                ← Database connection (reads .env.php)
├── database.sql          ← Initial schema
├── index_admin.php       ← Admin dashboard
├── index_user.php        ← User dashboard
├── login_admin.php       ← Admin login
├── login_user.php        ← User login
├── anggota/              ← Member management
├── buku/                 ← Book management
├── kategori/             ← Category management
├── pinjam/               ← Loan management
├── user/                 ← User pages
└── includes/             ← Shared components
```

---

## Features

✅ Admin Dashboard  
✅ User Dashboard  
✅ Member Management  
✅ Book Management  
✅ Category Management  
✅ Loan/Borrow System  
✅ Announcements  
✅ Wishlist  
✅ Login History  
✅ Pengembalian via GoSend / GrabExpress (dipesan user, admin konfirmasi) — lihat FITUR_GOSEND.md  
✅ Rating, ulasan & penanda "sudah dibaca"  
✅ Responsive Design (Bootstrap 5)  

---

## Technologies

- **Backend:** PHP 7.4+
- **Database:** MySQL / MariaDB
- **Frontend:** Bootstrap 5, vanilla PHP
- **Server:** Apache (Laragon)

---

## Security Features

✅ PDO with prepared statements (anti-SQL injection)  
✅ Password hashing (password_verify)  
✅ Output escaping (htmlspecialchars)  
✅ Session-based authentication  
✅ Environment variable protection  
✅ Login history tracking  

---

## Support

For issues or questions, check:
1. `.env.php` credentials are correct
2. Database is running
3. Apache/PHP is enabled
4. File permissions are correct (`.env.php` should be 600)


## Fix upload foto profil & banner (v30.1)
- `uploads/profile` sekarang 777 + `includes/profile.php` mencoba `chmod` sendiri bila folder tidak writable.
- Jika masih gagal di macOS/XAMPP: `chmod -R 777 /Applications/XAMPP/xamppfiles/htdocs/libello_13/uploads`

## Admin → Members terhubung ke profil member (v30.3: tampilan kartu dirapikan — nama tidak lagi tertutup banner, tinggi kartu rata, ada target baca & badge)
- `anggota/index.php`: kartu member menampilkan banner, foto profil + frame, level/XP, status, terakhir login, badge overdue.
- `anggota/detail.php`: profil lengkap (banner, foto, level, XP, badge, target baca, quote, bio) + moderasi (hapus foto / banner / teks profil).
- `anggota/delete.php`: ikut menghapus file foto & banner member dari server.
- `includes/profile.php`: helper admin baru `profile_admin_card()`, `profile_admin_css()`, `profile_delete_all_files()`.
