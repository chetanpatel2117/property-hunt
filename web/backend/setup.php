<?php
/**
 * Database Setup Script
 * Run this once to initialize the database
 * Access via: http://localhost/web/backend/setup.php
 */

require_once 'config.php';

if (!$db_connected) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

// Read the SQL file
$sql_file = '../../db/database.sql';

if (!file_exists($sql_file)) {
    die(json_encode(['success' => false, 'message' => 'database.sql file not found']));
}

$sql = file_get_contents($sql_file);

// Split into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

// Execute each statement
$success_count = 0;
$error_count = 0;
$errors = array();

foreach ($statements as $statement) {
    if (!empty($statement) && !preg_match('/^--/', $statement)) {
        try {
            if ($conn->query($statement)) {
                $success_count++;
            } else {
                $error_msg = "Error: " . $conn->error . "\nStatement: " . substr($statement, 0, 100) . "...";
                $errors[] = $error_msg;
                $error_count++;
            }
        } catch (Exception $e) {
            $errors[] = "Exception: " . $e->getMessage();
            $error_count++;
        }
    }
}

// Return result
$result = [
    'success' => ($error_count === 0),
    'message' => "Setup complete. $success_count statements executed, $error_count errors.",
    'success_count' => $success_count,
    'error_count' => $error_count,
    'errors' => $errors
];

// Check if tables were created
if ($error_count === 0) {
    // Verify tables exist
    $result['tables'] = array();
    $tables = ['users', 'agents', 'properties', 'property_images', 'property_documents', 
               'favorites', 'inquiries', 'reviews', 'shopping_cart', 'orders', 'order_items', 'admin_users'];
    
    foreach ($tables as $table) {
        $check = $conn->query("SHOW TABLES LIKE '$table'");
        $result['tables'][$table] = $check && $check->num_rows > 0;
    }
}

header('Content-Type: application/json');
echo json_encode($result, JSON_PRETTY_PRINT);

$conn->close();
?>
