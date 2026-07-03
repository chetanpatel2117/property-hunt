<?php
require_once 'config.php';

// DEBUG helpers: enable errors and log to file (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents("php://input");
    // dump last request for debugging
    @file_put_contents(__DIR__ . '/last_request.txt', $raw);

    if ($raw === false || trim($raw) === '') {
        echo json_encode(['success' => false, 'message' => 'Empty request body']);
        exit;
    }

    $data = json_decode($raw, true);
    if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON: ' . json_last_error_msg()]);
        exit;
    }
    
    // Validate input
    if (!isset($data['name']) || !isset($data['email']) || !isset($data['password']) || !isset($data['confirm'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }
    
    $name = trim($data['name']);
    $email = strtolower(trim($data['email']));
    $password = $data['password'];
    $confirm = $data['confirm'];
    
    // Validate name (2-100 characters)
    if (strlen($name) < 2 || strlen($name) > 100) {
        echo json_encode(['success' => false, 'message' => 'Name must be 2-100 characters']);
        exit;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }
    
    // Validate password match
    if ($password !== $confirm) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
        exit;
    }
    
    // Validate password length (minimum 6 characters)
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
        exit;
    }
    
    // Validate password has at least one number
    if (!preg_match('/\d/', $password)) {
        echo json_encode(['success' => false, 'message' => 'Password must contain at least one number']);
        exit;
    }
    
    // Validate phone if provided (10 digits)
    $phone = isset($data['phone']) ? trim($data['phone']) : '';
    if ($phone !== '') {
        $phoneDigits = preg_replace('/\D/', '', $phone);
        if (strlen($phoneDigits) !== 10) {
            echo json_encode(['success' => false, 'message' => 'Phone number must be 10 digits']);
            exit;
        }
        $phone = $phoneDigits;
    }
    
    // Check if email already exists
    $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $result = $checkEmail->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already registered']);
        $checkEmail->close();
        exit;
    }
    $checkEmail->close();
    
    // Hash password (use password_hash for secure storage)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user (include phone)
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $hashedPassword, $phone);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Account created successfully!',
            'user_id' => $stmt->insert_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $stmt->error]);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>
