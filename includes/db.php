<?php
/**
 * Database connection (shared)
 * Path: includes/db.php
 *
 * Usage:
 *   require_once __DIR__ . '/includes/db.php';
 *   // or from includes/: require_once __DIR__ . '/db.php';
 *   $conn = db_connect();
 */

// define('DB_HOST', 'localhost');
// define('DB_USER', 'root');
// define('DB_PASS', '');
// define('DB_NAME', 'laporan_db');
// define('DB_CHARSET', 'utf8mb4');

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'synergy1_hazwani');
define('DB_PASS', '?Kl4DV];s7DJ49?t');
define('DB_NAME', 'synergy1_khorenming_laporan_db');
define('DB_CHARSET', 'utf8mb4');

/**
 * @return mysqli
 */
function db_connect(): mysqli
{
    static $conn = null;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    mysqli_report(MYSQLI_REPORT_OFF);

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        http_response_code(500);
        die('Database connection failed: ' . htmlspecialchars($conn->connect_error));
    }

    $conn->set_charset(DB_CHARSET);

    return $conn;
}
