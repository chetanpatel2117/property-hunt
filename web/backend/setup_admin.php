<?php
require_once 'config.php';

// Admin credentials
$username = 'daksh01@gmail.com';
$email = 'daksh01@gmail.com';
$password = '12345678';

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

try {
    // First, check if admin already exists
    $checkQuery = "SELECT id FROM admin_users WHERE username = ? OR email = ?";
    $checkStmt = $conn->prepare($checkQuery);
    
    if (!$checkStmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $checkStmt->bind_param('ss', $username, $email);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows > 0) {
        // Admin already exists, update the password
        $updateQuery = "UPDATE admin_users SET password = ? WHERE username = ?";
        $updateStmt = $conn->prepare($updateQuery);
        
        if (!$updateStmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $updateStmt->bind_param('ss', $hashedPassword, $username);
        $updateStmt->execute();
        
        echo json_encode([
            'success' => true,
            'message' => 'Admin password updated successfully',
            'username' => $username,
            'email' => $email
        ]);
        $updateStmt->close();
    } else {
        // Create new admin user
        $insertQuery = "INSERT INTO admin_users (username, email, password) VALUES (?, ?, ?)";
        $insertStmt = $conn->prepare($insertQuery);
        
        if (!$insertStmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $insertStmt->bind_param('sss', $username, $email, $hashedPassword);
        $insertStmt->execute();
        
        if ($insertStmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Admin user created successfully',
                'username' => $username,
                'email' => $email
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to create admin user'
            ]);
        }
        $insertStmt->close();
    }
    
    $checkStmt->close();
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
