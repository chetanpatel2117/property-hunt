<?php
require_once 'config.php';

// Simulate the data that would come from JSON
$data = [
    'name' => 'Test User',
    'email' => 'test4@example.com',
    'phone' => '1234567890',
    'password' => 'password123',
    'confirm' => 'password123'
];

// Copy the validation logic from register.php
$name = trim($data['name']);
$email = strtolower(trim($data['email']));
$password = $data['password'];
$confirm = $data['confirm'];
$phone = isset($data['phone']) ? trim($data['phone']) : '';

// Validate name
if (strlen($name) < 2 || strlen($name) > 100) {
    echo "Name validation failed\n";
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Email validation failed\n";
    exit;
}

// Validate password match
if ($password !== $confirm) {
    echo "Password mismatch\n";
    exit;
}

// Validate password length
if (strlen($password) < 6) {
    echo "Password too short\n";
    exit;
}

// Validate password has number
if (!preg_match('/\d/', $password)) {
    echo "Password needs number\n";
    exit;
}

// Validate phone
if ($phone !== '') {
    $phoneDigits = preg_replace('/\D/', '', $phone);
    if (strlen($phoneDigits) !== 10) {
        echo "Phone validation failed\n";
        exit;
    }
    $phone = $phoneDigits;
}

// Check if email exists
$checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
$checkEmail->bind_param("s", $email);
$checkEmail->execute();
$result = $checkEmail->get_result();

if ($result->num_rows > 0) {
    echo "Email already exists\n";
    $checkEmail->close();
    exit;
}
$checkEmail->close();

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $conn->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $hashedPassword, $phone);

if ($stmt->execute()) {
    echo "User inserted successfully! ID: " . $stmt->insert_id . "\n";
} else {
    echo "Insert failed: " . $stmt->error . "\n";
}

$stmt->close();
$conn->close();
?>