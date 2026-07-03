<?php
header('Content-Type: application/json');
require_once 'config.php';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

$email = $input['email'] ?? '';
$password = $input['password'] ?? '';

// Validate input
if (empty($email) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Email/Username and password are required'
    ]);
    exit;
}

try {
    if (!isset($conn) || !($conn instanceof mysqli)) {
        throw new Exception('Database connection not initialized');
    }

    // Query admin_users table
    $query = "SELECT id, username, email, password FROM admin_users WHERE (email = ? OR username = ?)";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param('ss', $email, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid credentials'
        ]);
        $stmt->close();
        exit;
    }
    
    $admin = $result->fetch_assoc();
    $stmt->close();
    
    $passwordOk = false;
    $isLegacyPlainText = false;
    
    if (password_verify($password, $admin['password'])) {
        $passwordOk = true;
    } elseif ($password === $admin['password']) {
        // Support legacy plain-text admin passwords and upgrade them to a hash.
        $passwordOk = true;
        $isLegacyPlainText = true;
    }
    
    if ($passwordOk) {
        if ($isLegacyPlainText) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $updateStmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
            if ($updateStmt) {
                $updateStmt->bind_param('si', $newHash, $admin['id']);
                $updateStmt->execute();
                $updateStmt->close();
            }
        }

        session_start();
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_email'] = $admin['email'];
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'admin' => [
                'id' => $admin['id'],
                'username' => $admin['username'],
                'email' => $admin['email']
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid credentials'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
