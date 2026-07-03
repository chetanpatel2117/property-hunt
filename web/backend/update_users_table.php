<?php
require_once 'config.php';

// Add missing columns to users table
$alter_queries = [
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS alternate_phone VARCHAR(20)",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS pan_number VARCHAR(10)",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS aadhar_number VARCHAR(12)",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS gst_number VARCHAR(15)",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS company_name VARCHAR(255)",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS preferred_language ENUM('english', 'hindi', 'tamil', 'telugu', 'kannada', 'marathi', 'gujarati', 'bengali') DEFAULT 'english'",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS preferred_currency ENUM('INR', 'USD', 'EUR') DEFAULT 'INR'",
    "ALTER TABLE users MODIFY COLUMN role ENUM('buyer', 'seller', 'agent', 'builder', 'investor') DEFAULT 'buyer'"
];

$success_count = 0;
foreach ($alter_queries as $query) {
    if ($conn->query($query)) {
        $success_count++;
    } else {
        echo "Error: " . $conn->error . "\n";
    }
}

echo json_encode(['success' => true, 'message' => "Updated $success_count columns in users table"]);

$conn->close();
?>