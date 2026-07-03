<?php
require_once 'config.php';

// Test data
$data = [
    'name' => 'Test User',
    'email' => 'test@example.com',
    'phone' => '1234567890',
    'password' => 'password123',
    'confirm' => 'password123'
];

// Simulate JSON POST request
$_SERVER['REQUEST_METHOD'] = 'POST';

// Put JSON data into php://input
$jsonData = json_encode($data);
file_put_contents('php://input', $jsonData);

// Include register.php logic
ob_start();
include 'register.php';
$output = ob_get_clean();

echo "Response: " . $output . PHP_EOL;

// Check if user was inserted
$result = $conn->query("SELECT * FROM users WHERE email = 'test@example.com'");
if ($result->num_rows > 0) {
    echo "User inserted successfully!" . PHP_EOL;
    $user = $result->fetch_assoc();
    print_r($user);
} else {
    echo "User not inserted." . PHP_EOL;
}

$conn->close();
?>