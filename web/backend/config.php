<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'property hunt');

// Create connection with better handling and optional automatic DB creation
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db_connected = false;
$conn = null;

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset("utf8mb4");
    $db_connected = true;
} catch (mysqli_sql_exception $e) {
    $msg = $e->getMessage();
    if (stripos($msg, 'Unknown database') !== false) {
        // Attempt to create the database and reconnect
        try {
            $tmp = new mysqli(DB_HOST, DB_USER, DB_PASS);
            $db = $tmp->real_escape_string(DB_NAME);
            $tmp->query("CREATE DATABASE IF NOT EXISTS `{$db}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $tmp->close();
            // Try reconnect
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $conn->set_charset("utf8mb4");
            $db_connected = true;
        } catch (mysqli_sql_exception $e2) {
            // Database creation failed - set flag but don't die, let API handle it with fallback
            $db_connected = false;
            $conn = null;
        }
    } else {
        // Database connection failed - set flag but don't die, let API handle it with fallback
        $db_connected = false;
        $conn = null;
    }
}

// Set CORS headers (only for web requests)
if (isset($_SERVER['REQUEST_METHOD'])) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    header('Content-Type: application/json');

    // Handle preflight requests
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        exit(0);
    }
}
?>
