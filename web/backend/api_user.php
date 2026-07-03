<?php
require_once __DIR__ . '/config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_user_id']) || empty($_SESSION['admin_user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$rawInput = file_get_contents('php://input');
$inputData = json_decode($rawInput, true);
$action = $_GET['action'] ?? $_POST['action'] ?? ($inputData['action'] ?? '');

switch ($action) {
    case 'change_password':
        changePassword($conn, intval($_SESSION['admin_user_id']), $inputData);
        break;
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
        break;
}

function changePassword($conn, $admin_id, $inputData) {
    $current_password = trim($inputData['current_password'] ?? '');
    $new_password = trim($inputData['new_password'] ?? '');
    $confirm_password = trim($inputData['confirm_password'] ?? '');

    if ($current_password === '' || $new_password === '' || $confirm_password === '') {
        echo json_encode(['success' => false, 'error' => 'All password fields are required']);
        return;
    }

    if ($new_password !== $confirm_password) {
        echo json_encode(['success' => false, 'error' => 'New passwords do not match']);
        return;
    }

    if (strlen($new_password) < 6) {
        echo json_encode(['success' => false, 'error' => 'New password must be at least 6 characters']);
        return;
    }

    $stmt = $conn->prepare('SELECT password FROM admin_users WHERE id = ?');
    $stmt->bind_param('i', $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if (!$result || $result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Admin user not found']);
        $stmt->close();
        return;
    }

    $user = $result->fetch_assoc();
    $stmt->close();

    $storedPassword = $user['password'];
    $passwordOk = false;
    if (password_verify($current_password, $storedPassword)) {
        $passwordOk = true;
    } elseif ($current_password === $storedPassword) {
        $passwordOk = true;
    }

    if (!$passwordOk) {
        echo json_encode(['success' => false, 'error' => 'Current password is incorrect']);
        return;
    }

    $hash = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('UPDATE admin_users SET password = ? WHERE id = ?');
    $stmt->bind_param('si', $hash, $admin_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Password changed successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to update password']);
    }
    $stmt->close();
}

$conn->close();
?>
