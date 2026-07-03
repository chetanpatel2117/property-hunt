<?php
require_once 'config.php';

// Read the SQL file
$sql = file_get_contents('../../db/database.sql');

// Split into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

// Execute each statement
$success_count = 0;
$error_count = 0;

foreach ($statements as $statement) {
    if (!empty($statement) && !preg_match('/^--/', $statement)) {
        try {
            if ($conn->query($statement)) {
                $success_count++;
            } else {
                echo "Error executing: " . $statement . "\n";
                echo "Error: " . $conn->error . "\n";
                $error_count++;
            }
        } catch (Exception $e) {
            echo "Exception: " . $e->getMessage() . "\n";
            $error_count++;
        }
    }
}

echo json_encode([
    'success' => ($error_count === 0),
    'message' => "Database setup complete. $success_count statements executed successfully, $error_count errors."
]);

$conn->close();
?>