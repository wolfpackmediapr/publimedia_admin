<?php
/**
 * Database Configuration - Environment-based
 * Loads database credentials from .env file
 */

// Load environment variables from .env file
function loadEnv($path = __DIR__ . '/.env') {
    if (!file_exists($path)) {
        // Fallback to legacy db.php if .env doesn't exist (backwards compatibility)
        if (file_exists(__DIR__ . '/db.php')) {
            return false; // Signal to use legacy config
        }
        die("Configuration error: .env file not found. Copy .env.example to .env and configure your database credentials.");
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        // Parse KEY=VALUE pairs
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            $value = trim($value, '"\'');
            
            // Set as constant if not already defined
            if (!defined($key)) {
                define($key, $value);
            }
        }
    }
    return true;
}

// Try to load .env, fallback to db.php constants if not available
$envLoaded = loadEnv();

if ($envLoaded) {
    // Use environment variables
    define("HOST", DB_HOST);
    define("PORT", DB_PORT);
    define("USER", DB_USER);
    define("PASS", DB_PASS);
    define("DB", DB_NAME);
} else {
    // Fallback to legacy db.php (backwards compatibility during migration)
    require_once(__DIR__ . '/db.php');
}

// Database connection functions
function phpmkr_db_connect($HOST, $USER, $PASS, $DB, $PORT)
{
    $conn = mysqli_connect($HOST, $USER, $PASS, $DB, $PORT);
    return $conn;
}

function phpmkr_db_close($conn)
{
    mysqli_close($conn);
}

function phpmkr_query($strsql, $conn)
{
    $rs = mysqli_query($conn, $strsql);
    return $rs;
}

function phpmkr_num_rows($rs)
{
    return @mysqli_num_rows($rs);
}

function phpmkr_fetch_array($rs)
{
    return mysqli_fetch_array($rs);
}

function phpmkr_fetch_row($rs)
{
    return mysqli_fetch_row($rs);
}

function phpmkr_free_result($rs)
{
    @mysqli_free_result($rs);
}

function phpmkr_data_seek($rs, $cnt)
{
    @mysqli_data_seek($rs, $cnt);
}

function phpmkr_error($conn)
{
    return mysqli_error($conn);
}

function phpmkr_insert_id($conn)
{
    return @mysqli_insert_id($conn);
}

function phpmkr_affected_rows($conn)
{
    return @mysqli_affected_rows($conn);
}

// SQL helper functions
function AdjustSql($str) {
    $sWrk = trim($str);
    $sWrk = addslashes($sWrk);
    return $sWrk;
}

function ewBuildSql($sSelect, $sWhere, $sGroupBy, $sHaving, $sOrderBy, $sFilter, $sSort, $sLimit) {
    $sDbWhere = $sWhere;
    if ($sDbWhere != "") {
        $sDbWhere = "(" . $sDbWhere . ")";
    }
    if ($sFilter != "") {
        if ($sDbWhere != "") $sDbWhere .= " AND ";
        $sDbWhere .= "(" . $sFilter . ")";
    }
    $sDbOrderBy = $sOrderBy;
    if ($sSort != "") {
        $sDbOrderBy = $sSort;
    }
    $sSql = $sSelect;
    if ($sDbWhere != "") {
        $sSql .= " WHERE " . $sDbWhere;
    }
    if ($sGroupBy != "") {
        $sSql .= " GROUP BY " . $sGroupBy;
    }
    if ($sHaving != "") {
        $sSql .= " HAVING " . $sHaving;
    }
    If ($sDbOrderBy != "") {
        $sSql .= " ORDER BY " . $sDbOrderBy;
    }
    If ($sLimit != "") {
        $sSql .= " " . $sLimit;
    }
    return $sSql;
}
?>
