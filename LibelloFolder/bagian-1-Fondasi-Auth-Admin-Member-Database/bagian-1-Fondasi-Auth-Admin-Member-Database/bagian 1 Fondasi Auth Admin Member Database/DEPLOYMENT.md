# Secure Deployment Guide

## Pre-Deployment Security Checklist

### 1. Environment Configuration (.env.php)

**Local Development:**
```bash
# File already exists: .env.php
# Contains your local credentials
```

**Before Pushing to Git:**
```bash
# Make sure .env.php is in .gitignore (✅ already included)
git status  # Should NOT show .env.php
```

**On Production Server:**
```bash
# 1. Clone repository (no .env.php included)
git clone <your-repo-url> perpustakaan

# 2. Create .env.php from template
cp .env.example .env.php

# 3. Edit .env.php with production credentials
nano .env.php  # or use your preferred editor

# 4. Set file permissions (read-only for web server)
chmod 600 .env.php
```

### 2. Database Security

**On Production:**
- ✅ Use strong passwords (mix: uppercase, lowercase, numbers, symbols)
- ✅ Create separate DB user for app (not root)
- ✅ Restrict DB user privileges (only SELECT, INSERT, UPDATE, DELETE)
- ✅ Use different password than local development

**Example - Production DB User:**
```sql
CREATE USER 'library_app'@'localhost' IDENTIFIED BY 'StrongPassword#2024!';
GRANT SELECT, INSERT, UPDATE, DELETE ON library.* TO 'library_app'@'localhost';
FLUSH PRIVILEGES;
```

Then in `.env.php`:
```php
define('DB_USER', 'library_app');
define('DB_PASS', 'StrongPassword#2024!');
```

### 3. PHP Security Settings

**php.ini on Production:**
```ini
display_errors = Off          # Never show errors to users
log_errors = On               # Log errors instead
error_log = /var/log/php.log  # Log file location
```

**In Application:**
```php
// .env.php - Set to false on production
define('APP_DEBUG', false);  // Prevents showing debug info
```

### 4. File Structure After Deployment

```
perpustakaan/
├── .env.php          ← NOT in git (generated on server)
├── .env.example      ← Template (shared on git)
├── .gitignore        ← Excludes .env.php
├── db.php            ← Reads from .env.php
├── index_user.php
├── index_admin.php
└── ... (other files)
```

### 5. Git Workflow

**For Team/Open Source:**

1. **Developer clones repo:**
   ```bash
   git clone <repo>
   cp .env.example .env.php
   # Edit .env.php with local credentials
   ```

2. **Push to GitHub:**
   ```bash
   git push  # .env.php NOT included (due to .gitignore)
   ```

3. **On Production Server:**
   ```bash
   git pull  # Get latest code
   # .env.php already exists (created in step 1)
   # Update if needed: nano .env.php
   ```

### 6. Verification Checklist

Before going live:

- ✅ `.env.php` exists and has production credentials
- ✅ `.env.php` is in `.gitignore`
- ✅ `APP_DEBUG` set to `false`
- ✅ Database credentials are strong & unique
- ✅ DB user has limited privileges
- ✅ File permissions: `chmod 600 .env.php`
- ✅ Test database connection works
- ✅ `.env.php` is NOT in git history

### 7. Troubleshooting

**Error: ".env.php file not found"**
```bash
cp .env.example .env.php
nano .env.php  # Fill in credentials
```

**Database connection still fails:**
```bash
# Check file exists
ls -la .env.php

# Check permissions
chmod 600 .env.php

# Test PHP can read it
php -r "require '.env.php'; echo DB_HOST;"
```

---

## Summary: Key Files

| File | Git | Purpose |
|------|-----|---------|
| `.env.php` | ❌ NO | Production credentials (local) |
| `.env.example` | ✅ YES | Template for others |
| `.gitignore` | ✅ YES | Excludes sensitive files |
| `db.php` | ✅ YES | Reads from `.env.php` |

