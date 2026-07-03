<?php
require_once __DIR__ . '/config.php';
session_start();

function requireAdminLogin() {
    if (!isset($_SESSION['admin_user_id']) || empty($_SESSION['admin_user_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized. Please login first.']);
        exit;
    }
}

function getAdminSession() {
    return [
        'id' => $_SESSION['admin_user_id'] ?? null,
        'username' => $_SESSION['admin_username'] ?? null,
        'email' => $_SESSION['admin_email'] ?? null,
    ];
}
?>
