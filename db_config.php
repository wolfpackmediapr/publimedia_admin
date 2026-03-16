<?php
/**
 * Database Configuration with Environment Variable Support
 * 
 * This file replaces hardcoded credentials with environment variables
 * for better security and deployment flexibility.
 * 
 * MIGRATION GUIDE:
 * 1. Copy .env.example to .env
 * 2. Update .env with your actual credentials
 * 3. Replace db.php include with db_config.php in your application
 * 4. Test thoroughly before deploying
 * 
 * SECURITY NOTES:
 * - Never commit .env to version control
 * - Set proper file permissions: chmod 600 .env
 * - Use different credentials per environment
 */

// Load environment variables from .env file
function loadEnvFile($path = __DIR__ . '/.env') {
    if (!file_exists($path)) {
        // Fallback to legacy db.php if .env doesn't exist yet
        error_log("Warning: .env file not found at $path. Using legacy configuration.");
        return false;
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parse KEY=VALUE
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            $value = trim($value, '"\'');
            
            // Set environment variable
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
    
    return true;
}

// Load .env file
$envLoaded = loadEnvFile();

// Define database constants from environment variables
if ($envLoaded && getenv('DB_HOST')) {
    define("HOST", getenv('DB_HOST'));
    define("PORT", getenv('DB_PORT') ?: 3306);
    define("USER", getenv('DB_USER'));
    define("PASS", getenv('DB_PASS'));
    define("DB", getenv('DB_NAME'));
} else {
    // Fallback to legacy configuration
    // THIS SECTION SHOULD BE REMOVED AFTER MIGRATION
    define("HOST", "192.168.1.11");
    define("PORT", 3306);
    define("USER", "pmonline");
    define("PASS", "Admin#007");
    define("DB", "pmonline");
    
    error_log("Warning: Using legacy hardcoded database credentials. Please migrate to .env configuration.");
}

// Include original database functions
require_once __DIR__ . '/db.php';
?>
