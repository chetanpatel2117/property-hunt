<?php
require_once 'config.php';

// Get user ID from email
$user_id = null;
$user_email = isset($_POST['user_email']) ? $_POST['user_email'] : (isset($_GET['user_email']) ? $_GET['user_email'] : '');

if ($user_email) {
    $email = $conn->real_escape_string($user_email);
    $result = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
    }
}

header('Content-Type: application/json');

if (!$user_id) {
    echo json_encode(['success' => false, 'error' => 'User not authenticated']);
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : '');

switch($action) {
    case 'create':
        createOrder($conn, $user_id);
        break;
    case 'get':
        getOrder($conn, $user_id);
        break;
    case 'list':
        listOrders($conn, $user_id);
        break;
    case 'update':
        updateOrder($conn, $user_id);
        break;
    default:
        listOrders($conn, $user_id);
}

function createOrder($conn, $user_id) {
    // Get order details from POST
    $total_amount = floatval($_POST['total_amount'] ?? 0);
    $tax_amount = floatval($_POST['tax_amount'] ?? 0);
    $payment_method = $conn->real_escape_string($_POST['payment_method'] ?? '');
    $billing_name = $conn->real_escape_string($_POST['billing_name'] ?? '');
    $billing_email = $conn->real_escape_string($_POST['billing_email'] ?? '');
    $billing_phone = $conn->real_escape_string($_POST['billing_phone'] ?? '');
    $billing_address = $conn->real_escape_string($_POST['billing_address'] ?? '');
    $billing_city = $conn->real_escape_string($_POST['billing_city'] ?? '');
    $billing_state = $conn->real_escape_string($_POST['billing_state'] ?? '');
    $billing_zip = $conn->real_escape_string($_POST['billing_zip'] ?? '');
    
    // Validate required fields
    if (empty($billing_name) || empty($billing_email) || empty($billing_phone) || 
        empty($billing_address) || empty($billing_city) || empty($billing_state) || 
        empty($billing_zip) || empty($payment_method)) {
        echo json_encode(['success' => false, 'error' => 'Missing required billing fields']);
        return;
    }
    
    // Validate email format
    if (!filter_var($billing_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Invalid email format']);
        return;
    }
    
    // Validate phone (10 digits)
    $phoneDigits = preg_replace('/\D/', '', $billing_phone);
    if (strlen($phoneDigits) !== 10) {
        echo json_encode(['success' => false, 'error' => 'Phone number must be 10 digits']);
        return;
    }
    
    // Validate ZIP code (5-6 digits)
    $zipDigits = preg_replace('/\s/', '', $billing_zip);
    if (!preg_match('/^\d{5,6}$/', $zipDigits)) {
        echo json_encode(['success' => false, 'error' => 'Invalid ZIP code format']);
        return;
    }

    // Handle documentation uploads
    $uploadedFiles = [];
    if (!empty($_FILES['documents'])) {
        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileCount = count($_FILES['documents']['name']);
        for ($i = 0; $i < $fileCount; $i++) {
            if ($_FILES['documents']['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            $originalName = basename($_FILES['documents']['name'][$i]);
            $fileSize = $_FILES['documents']['size'][$i];
            $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            if (!in_array($fileExt, $allowedExtensions)) {
                echo json_encode(['success' => false, 'error' => 'Invalid document type: ' . $originalName]);
                return;
            }

            if ($fileSize > 5 * 1024 * 1024) {
                echo json_encode(['success' => false, 'error' => 'Document is too large: ' . $originalName]);
                return;
            }

            $savedName = uniqid('doc_', true) . '.' . $fileExt;
            $destination = $uploadDir . $savedName;

            if (move_uploaded_file($_FILES['documents']['tmp_name'][$i], $destination)) {
                $uploadedFiles[] = $savedName;
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to upload document: ' . $originalName]);
                return;
            }
        }
    }
    
    // Validate payment method
    if (!in_array($payment_method, ['card', 'upi'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid payment method']);
        return;
    }
    
    // Validate amounts
    if ($total_amount <= 0 || $tax_amount < 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid amount']);
        return;
    }
    
    // Get cart items
    $cart_items = json_decode($_POST['cart_items'] ?? '[]', true);
    
    if (!$cart_items || empty($cart_items)) {
        echo json_encode(['success' => false, 'error' => 'Cart is empty']);
        return;
    }
    
    // Generate order number
    $order_number = 'ORD-' . date('YmdHis') . '-' . rand(1000, 9999);
    
    // Create order
    $documentationFilesJson = $uploadedFiles ? $conn->real_escape_string(json_encode($uploadedFiles)) : null;
    $insert_query = "INSERT INTO orders 
                     (user_id, order_number, total_amount, tax_amount, payment_method, 
                      billing_name, billing_email, billing_phone, billing_address, 
                      billing_city, billing_state, billing_zip, documentation_files, created_at) 
                     VALUES 
                     ($user_id, '$order_number', $total_amount, $tax_amount, '$payment_method',
                      '$billing_name', '$billing_email', '$billing_phone', '$billing_address',
                      '$billing_city', '$billing_state', '$billing_zip', " . ($documentationFilesJson !== null ? "'" . $documentationFilesJson . "'" : 'NULL') . ", NOW())";
    
    if ($conn->query($insert_query)) {
        $order_id = $conn->insert_id;
        
        // Insert order items
        $all_items_inserted = true;
        foreach ($cart_items as $item) {
            $property_id = intval($item['property_id']);
            $property_title = $conn->real_escape_string($item['title']);
            $property_city = $conn->real_escape_string($item['city']);
            $quantity = intval($item['quantity']);
            $price = floatval($item['price']);
            $subtotal = $price * $quantity;
            
            $item_query = "INSERT INTO order_items 
                          (order_id, property_id, property_title, property_city, quantity, price, subtotal)
                          VALUES 
                          ($order_id, $property_id, '$property_title', '$property_city', $quantity, $price, $subtotal)";
            
            if (!$conn->query($item_query)) {
                $all_items_inserted = false;
            }
        }
        
        // Clear user's cart
        $clear_cart = "DELETE FROM shopping_cart WHERE user_id = $user_id";
        $conn->query($clear_cart);
        
        if ($all_items_inserted) {
            echo json_encode([
                'success' => true,
                'message' => 'Order created successfully',
                'order_id' => $order_id,
                'order_number' => $order_number
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'message' => 'Order created but some items failed',
                'order_id' => $order_id,
                'order_number' => $order_number
            ]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to create order']);
    }
}

function getOrder($conn, $user_id) {
    $order_id = intval($_GET['order_id']);
    
    $query = "SELECT o.*, 
                     GROUP_CONCAT(
                        JSON_OBJECT('id', oi.id, 'property_id', oi.property_id, 'title', oi.property_title, 
                                    'city', oi.property_city, 'quantity', oi.quantity, 'price', oi.price, 'subtotal', oi.subtotal)
                     ) as items
              FROM orders o
              LEFT JOIN order_items oi ON o.id = oi.order_id
              WHERE o.id = $order_id AND o.user_id = $user_id
              GROUP BY o.id";
    
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $order = $result->fetch_assoc();
        if ($order['items']) {
            $order['items'] = json_decode('[' . $order['items'] . ']', true);
        } else {
            $order['items'] = [];
        }
        echo json_encode(['success' => true, 'order' => $order]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Order not found']);
    }
}

function listOrders($conn, $user_id) {
    $query = "SELECT o.* FROM orders o WHERE o.user_id = $user_id ORDER BY o.created_at DESC";
    
    $result = $conn->query($query);
    
    if ($result) {
        $orders = array();
        while ($row = $result->fetch_assoc()) {
            // Get order items
            $items_query = "SELECT * FROM order_items WHERE order_id = {$row['id']}";
            $items_result = $conn->query($items_query);
            $items = array();
            while ($item = $items_result->fetch_assoc()) {
                $items[] = $item;
            }
            $row['items'] = $items;
            $orders[] = $row;
        }
        echo json_encode(['success' => true, 'orders' => $orders]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error']);
    }
}

function updateOrder($conn, $user_id) {
    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);
    $payment_status = isset($_POST['payment_status']) ? $conn->real_escape_string($_POST['payment_status']) : null;
    
    $update_query = "UPDATE orders SET status = '$status'";
    if ($payment_status) {
        $update_query .= ", payment_status = '$payment_status'";
    }
    $update_query .= " WHERE id = $order_id AND user_id = $user_id";
    
    if ($conn->query($update_query)) {
        echo json_encode(['success' => true, 'message' => 'Order updated']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to update order']);
    }
}

$conn->close();
?>
