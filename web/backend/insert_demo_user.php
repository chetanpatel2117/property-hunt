<?php
require_once 'config.php';

// Demo user data
$demo_user = [
    'name' => 'Rahul Sharma',
    'email' => 'demo@example.com',
    'password' => password_hash('password123', PASSWORD_DEFAULT),
    'phone' => '+91-9876543210',
    'alternate_phone' => '+91-9876543211',
    'role' => 'buyer',
    'pan_number' => 'ABCDE1234F',
    'preferred_language' => 'english',
    'preferred_currency' => 'INR'
];

$stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, alternate_phone, role, pan_number, preferred_language, preferred_currency, is_verified) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");

if ($stmt) {
    $stmt->bind_param("sssssssss",
        $demo_user['name'],
        $demo_user['email'],
        $demo_user['password'],
        $demo_user['phone'],
        $demo_user['alternate_phone'],
        $demo_user['role'],
        $demo_user['pan_number'],
        $demo_user['preferred_language'],
        $demo_user['preferred_currency']
    );

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Demo user created successfully', 'user_id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to create user: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to prepare statement: ' . $conn->error]);
}

$conn->close();
?>