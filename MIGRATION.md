# Database Configuration Migration Guide

## Overview
This update improves security by moving database credentials from hard-coded values to environment variables.

## What Changed

### Before (Insecure ❌)
- Database credentials were hard-coded in `db.php`
- Credentials were committed to version control
- Risk of exposing sensitive data in public repos

### After (Secure ✅)
- Credentials stored in `.env` file (excluded from Git)
- `.env.example` template provided
- Backwards compatible with existing `db.php`

## Migration Steps

### For New Installations

1. **Copy the example environment file:**
   ```bash
   cp .env.example .env
   ```

2. **Edit `.env` with your database credentials:**
   ```bash
   nano .env  # or use your preferred editor
   ```

3. **Update your PHP files** to use the new config:
   ```php
   // Replace this:
   require_once("db.php");
   
   // With this:
   require_once("db.config.php");
   ```

### For Existing Installations

**Option A: Keep using `db.php` (legacy mode)**
- No changes needed
- `db.config.php` will automatically fall back to `db.php`
- Less secure but maintains compatibility

**Option B: Migrate to `.env` (recommended)**
1. Create `.env` from your current `db.php` credentials
2. Update PHP includes from `db.php` to `db.config.php`
3. Keep `db.php` as backup during testing
4. Once verified, remove `db.php`

## Security Benefits

1. **Credentials not in version control** - `.env` is git-ignored
2. **Environment-specific configs** - Different credentials per environment
3. **Industry standard** - Follows 12-factor app methodology
4. **Backwards compatible** - Gradual migration possible

## Files Changed

- **New:** `.gitignore` - Excludes sensitive files from Git
- **New:** `.env.example` - Template for database configuration
- **New:** `db.config.php` - Environment-based configuration loader
- **New:** `MIGRATION.md` - This documentation

## Next Steps

After confirming this works in testing:
1. Update all `require_once("db.php")` to `require_once("db.config.php")`
2. Delete `db.php` from the repository
3. Ensure `.env` is created on all deployment environments

## Questions?

Contact the development team or review the pull request description.
