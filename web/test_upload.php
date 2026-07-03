<?php
// Simple test for file upload to api_orders.php
// This is a basic test script

require_once 'backend/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulate the order data
    $orderData = [
        'user_id' => 1,
        'property_id' => 1,
        'billing_name' => 'Test User',
        'billing_email' => 'test@example.com',
        'billing_address' => '123 Test St',
        'billing_city' => 'Test City',
        'billing_state' => 'Test State',
        'billing_zip' => '12345',
        'billing_country' => 'Test Country',
        'total_amount' => 100.00,
        'status' => 'pending'
    ];

    // Handle file uploads
    $uploadedFiles = [];
    if (isset($_FILES['documentation_files'])) {
        $files = $_FILES['documentation_files'];
        $uploadDir = 'uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($files['name'] as $key => $name) {
            if ($files['error'][$key] === UPLOAD_ERR_OK) {
                $tmpName = $files['tmp_name'][$key];
                $fileSize = $files['size'][$key];
                $fileType = $files['type'][$key];

                // Validate file type
                $allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
                $fileExtension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

                if (!in_array($fileType, $allowedTypes) || !in_array($fileExtension, $allowedExtensions)) {
                    echo "Invalid file type for $name\n";
                    continue;
                }

                // Validate file size (5MB)
                if ($fileSize > 5 * 1024 * 1024) {
                    echo "File too large for $name\n";
                    continue;
                }

                // Generate unique filename
                $uniqueName = uniqid() . '_' . basename($name);
                $uploadPath = $uploadDir . $uniqueName;

                if (move_uploaded_file($tmpName, $uploadPath)) {
                    $uploadedFiles[] = $uniqueName;
                    echo "Uploaded $name as $uniqueName\n";
                } else {
                    echo "Failed to upload $name\n";
                }
            }
        }
    }

    // Insert into database
    $documentationFiles = implode(',', $uploadedFiles);
    $orderData['documentation_files'] = $documentationFiles;

    $columns = implode(',', array_keys($orderData));
    $placeholders = str_repeat('?,', count($orderData) - 1) . '?';
    $query = "INSERT INTO orders ($columns) VALUES ($placeholders)";

    $stmt = $conn->prepare($query);
    if ($stmt) {
        $types = str_repeat('s', count($orderData));
        $stmt->bind_param($types, ...array_values($orderData));
        if ($stmt->execute()) {
            echo "Order inserted with ID: " . $conn->insert_id . "\n";
        } else {
            echo "Failed to insert order: " . $stmt->error . "\n";
        }
        $stmt->close();
    } else {
        echo "Failed to prepare statement: " . $conn->error . "\n";
    }

    $conn->close();
} else {
    echo "This is a test script. Use POST method with files.\n";
}
?>