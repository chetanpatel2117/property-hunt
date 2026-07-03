<?php
require_once __DIR__ . '/config.php';
session_start();
header('Content-Type: application/json');

unset($_SESSION['admin_user_id']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_email']);

if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}

echo json_encode(['success' => true, 'message' => 'Logged out']);
$conn->close();
?>
