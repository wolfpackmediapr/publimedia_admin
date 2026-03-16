# Security Migration: Environment-Based Configuration

## Overview

This PR introduces environment variable support for database credentials, replacing hardcoded credentials in `db.php`. This improves security and deployment flexibility.

## What Changed

### New Files
- **`.env.example`** - Template for environment configuration
- **`.gitignore`** - Prevents `.env` from being committed
- **`db_config.php`** - New config loader with .env support
- **`SECURITY-MIGRATION.md`** - This migration guide

### Modified Files
- **`db.php`** - Added backward compatibility wrapper

## Why This Matters

### Security Improvements
1. **No credentials in version control** - Secrets stay out of Git history
2. **Environment-specific configs** - Different credentials per environment (dev/staging/prod)
3. **Reduced exposure** - Credentials in `.env` file with restricted permissions
4. **Easier credential rotation** - Update `.env` without code changes

### Before (❌ Insecure)
```php
define("HOST", "192.168.1.11");
define("PASS", "Admin#007");  // ← Visible in Git history!
```

### After (✅ Secure)
```php
// .env file (not in Git)
DB_HOST=192.168.1.11
DB_PASS=your_secure_password

// db_config.php
define("HOST", getenv('DB_HOST'));
define("PASS", getenv('DB_PASS'));
```

## Migration Steps

### 1. Create `.env` File
```bash
cp .env.example .env
chmod 600 .env  # Restrict permissions
```

### 2. Update Credentials
Edit `.env` with your actual database credentials:
```env
DB_HOST=your_host
DB_PORT=3306
DB_USER=your_user
DB_PASS=your_password
DB_NAME=your_database
```

### 3. Update Application Entry Points
Replace:
```php
require_once 'db.php';
```

With:
```php
require_once 'db_config.php';
```

**Or** keep using `db.php` (backward compatible during transition)

### 4. Test Thoroughly
```bash
# Test database connection
php -r "require 'db_config.php'; var_dump(defined('HOST'));"

# Run your application tests
```

### 5. Deploy
- Ensure `.env` is created on production server
- Verify `.env` is **not** in Git (`git status` should ignore it)
- Confirm file permissions: `ls -la .env` → `-rw-------`

## Backward Compatibility

✅ **No breaking changes** - `db.php` still works with hardcoded credentials as fallback

The migration is opt-in:
- `db.php` continues to work unchanged
- `db_config.php` loads `.env` if present, falls back to `db.php` constants if not

## Next Steps (Future PRs)

1. ✅ Add `.env` support (this PR)
2. ⏳ Migrate all include statements to use `db_config.php`
3. ⏳ Remove hardcoded credentials from `db.php`
4. ⏳ Add connection pooling
5. ⏳ Implement PDO/prepared statements for SQL injection prevention

## Security Checklist

After migration, verify:

- [ ] `.env` file exists and has correct credentials
- [ ] `.env` is in `.gitignore`
- [ ] `.env` has restrictive permissions (`chmod 600`)
- [ ] Application connects successfully using `.env` credentials
- [ ] Old hardcoded credentials are documented for removal
- [ ] Production server has secure `.env` configuration

## Questions?

Contact: Willow (CEO, WolfPack Media PR)

---

**⚠️ IMPORTANT:** Never commit `.env` to version control. Always use `.env.example` as a template.
