<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'property hunt');

// Create connection with better handling and optional automatic DB creation
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset("utf8mb4");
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
        } catch (mysqli_sql_exception $e2) {
            http_response_code(500);
            die(json_encode([
                'success' => false,
                'message' => "Database '" . DB_NAME . "' does not exist and automatic creation failed: " . $e2->getMessage(),
                'action' => "Import the provided \"db/database.sql\" (e.g. `mysql -u " . DB_USER . " -p < db/database.sql`) or create the database manually."
            ]));
        }
    } else {
        http_response_code(500);
        die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $msg]));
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
