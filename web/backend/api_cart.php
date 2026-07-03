<?php
require_once 'config.php';

header('Content-Type: application/json');

// Debug mode - log errors
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/api_errors.log');

// Get user ID from session or email parameter
$user_id = null;

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} elseif (isset($_POST['user_email']) && !empty($_POST['user_email'])) {
    // Get user ID from email using prepared statement
    $email = strtolower(trim($_POST['user_email']));
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if ($stmt) {
        $stmt->bind_param("s", $email);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $user_id = $user['id'];
            }
        }
        $stmt->close();
    } else {
        error_log("Prepare failed: " . $conn->error);
    }
} elseif (isset($_GET['user_email']) && !empty($_GET['user_email'])) {
    // Get user ID from email using prepared statement
    $email = strtolower(trim($_GET['user_email']));
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if ($stmt) {
        $stmt->bind_param("s", $email);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $user_id = $user['id'];
            }
        }
        $stmt->close();
    } else {
        error_log("Prepare failed: " . $conn->error);
    }
}

// Handle different operations
$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : '');

if (!$user_id) {
    echo json_encode(['success' => false, 'error' => 'User not authenticated']);
    exit;
}

switch($action) {
    case 'add':
        addToCart($conn, $user_id);
        break;
    case 'remove':
        removeFromCart($conn, $user_id);
        break;
    case 'get':
        getCart($conn, $user_id);
        break;
    case 'clear':
        clearCart($conn, $user_id);
        break;
    case 'update':
        updateCartItem($conn, $user_id);
        break;
    default:
        getCart($conn, $user_id);
}

function addToCart($conn, $user_id) {
    $property_id = intval($_POST['property_id'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Validate inputs
    if ($property_id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid property ID']);
        return;
    }
    
    if ($price <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid price']);
        return;
    }
    
    if ($quantity <= 0 || $quantity > 100) {
        echo json_encode(['success' => false, 'error' => 'Quantity must be between 1 and 100']);
        return;
    }
    
    // Check if property exists
    $checkProperty = $conn->query("SELECT id FROM properties WHERE id = $property_id AND status = 'available'");
    if (!$checkProperty || $checkProperty->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Property not found or unavailable']);
        return;
    }
    
    // Check if property already in cart
    $check_query = "SELECT id FROM shopping_cart WHERE user_id = $user_id AND property_id = $property_id";
    $result = $conn->query($check_query);
    
    if ($result && $result->num_rows > 0) {
        // Update quantity if already exists
        $update_query = "UPDATE shopping_cart SET quantity = quantity + $quantity, updated_at = NOW() 
                         WHERE user_id = $user_id AND property_id = $property_id";
        if ($conn->query($update_query)) {
            echo json_encode(['success' => true, 'message' => 'Cart updated']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to update cart']);
        }
    } else {
        // Insert new item
        $insert_query = "INSERT INTO shopping_cart (user_id, property_id, quantity, price, added_at) 
                         VALUES ($user_id, $property_id, $quantity, $price, NOW())";
        if ($conn->query($insert_query)) {
            echo json_encode(['success' => true, 'message' => 'Item added to cart']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to add to cart']);
        }
    }
}

function removeFromCart($conn, $user_id) {
    $property_id = intval($_POST['property_id'] ?? $_GET['property_id'] ?? 0);
    
    if ($property_id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid property ID']);
        return;
    }
    
    $delete_query = "DELETE FROM shopping_cart WHERE user_id = $user_id AND property_id = $property_id";
    if ($conn->query($delete_query)) {
        echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to remove item: ' . $conn->error]);
    }
}

function getCart($conn, $user_id) {
    $query = "SELECT sc.id, sc.user_id, sc.property_id, sc.quantity, sc.price, sc.added_at,
                     p.title, p.city, p.thumbnail_image, p.bedrooms, p.bathrooms, p.square_feet
              FROM shopping_cart sc
              LEFT JOIN properties p ON sc.property_id = p.id
              WHERE sc.user_id = $user_id
              ORDER BY sc.added_at DESC";
    
    $result = $conn->query($query);
    
    if ($result) {
        $cart_items = array();
        while ($row = $result->fetch_assoc()) {
            $cart_items[] = $row;
        }
        
        // Calculate totals
        $total_price = 0;
        $total_items = 0;
        foreach ($cart_items as $item) {
            $total_price += $item['price'] * $item['quantity'];
            $total_items += $item['quantity'];
        }
        
        echo json_encode([
            'success' => true,
            'items' => $cart_items,
            'total_items' => $total_items,
            'total_price' => $total_price,
            'count' => count($cart_items)
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error']);
    }
}

function clearCart($conn, $user_id) {
    $delete_query = "DELETE FROM shopping_cart WHERE user_id = $user_id";
    if ($conn->query($delete_query)) {
        echo json_encode(['success' => true, 'message' => 'Cart cleared']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to clear cart']);
    }
}

function updateCartItem($conn, $user_id) {
    $property_id = intval($_POST['property_id']);
    $quantity = intval($_POST['quantity']);
    
    if ($quantity <= 0) {
        removeFromCart($conn, $user_id);
        return;
    }
    
    $update_query = "UPDATE shopping_cart SET quantity = $quantity, updated_at = NOW() 
                     WHERE user_id = $user_id AND property_id = $property_id";
    if ($conn->query($update_query)) {
        echo json_encode(['success' => true, 'message' => 'Quantity updated']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to update quantity']);
    }
}

$conn->close();
?>
