<?php
require_once 'config.php';

// Fallback mock data for when database is unavailable
$mock_properties = array(
    1 => array(
        'id' => 1,
        'title' => 'Modern Luxury Villa',
        'price' => 5000000,
        'address' => '123 Premium Street',
        'city' => 'Mumbai',
        'state' => 'Maharashtra',
        'bedrooms' => 4,
        'bathrooms' => 3,
        'square_feet' => 4500,
        'parking_spaces' => 2,
        'property_type' => 'Villa',
        'status' => 'Available',
        'description' => 'A beautiful modern luxury villa with premium amenities.',
        'agency_name' => 'Premium Properties',
        'owner_name' => 'John Doe',
        'images' => array(
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=640&h=480',
            'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=640&h=480'
        ),
        'documents' => array()
    )
);

// Get all properties or search
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get details for a single property by ID
    if (isset($_GET['id'])) {
        $property_id = intval($_GET['id']);
        
        // Use mock data if database not connected
        if (!$db_connected) {
            if (isset($mock_properties[$property_id])) {
                echo json_encode(['success' => true, 'property' => $mock_properties[$property_id]]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Property not found']);
            }
            exit;
        }
        
        // Try database first
        try {
            $stmt = $conn->prepare("SELECT p.*, a.agency_name, u.name as owner_name FROM properties p 
                                     LEFT JOIN agents a ON p.agent_id = a.id 
                                     LEFT JOIN users u ON p.owner_id = u.id 
                                     WHERE p.id = ? AND p.is_active = TRUE");
            $stmt->bind_param("i", $property_id);
        } catch (Exception $e) {
            // Database connection failed, use mock data
            if (isset($mock_properties[$property_id])) {
                echo json_encode(['success' => true, 'property' => $mock_properties[$property_id]]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Property not found (using mock data)']);
            }
            exit;
        }
        
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();

                $img_result = $conn->query("SELECT image_url FROM property_images WHERE property_id = {$row['id']} ORDER BY is_primary DESC LIMIT 5");
                $images = array();
                while ($img = $img_result->fetch_assoc()) {
                    $images[] = $img['image_url'];
                }
                $row['images'] = $images;

                $doc_result = $conn->query("SELECT id, document_url, document_name, document_type, file_size, mime_type, created_at FROM property_documents WHERE property_id = {$row['id']} ORDER BY created_at DESC");
                $documents = array();
                while ($doc = $doc_result->fetch_assoc()) {
                    $documents[] = $doc;
                }
                $row['documents'] = $documents;

                echo json_encode(['success' => true, 'property' => $row]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Property not found']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        $stmt->close();
        exit;
    }

    // Check if this is a request for user ID
    if (isset($_GET['user_email'])) {
        $email = strtolower(trim($_GET['user_email']));
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                echo json_encode(['success' => true, 'user_id' => $user['id']]);
            } else {
                echo json_encode(['success' => false, 'message' => 'User not found']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        $stmt->close();
        exit;
    }

    $city = isset($_GET['city']) ? trim($_GET['city']) : '';
    $min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
    $max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : PHP_INT_MAX;
    $type = isset($_GET['type']) ? trim($_GET['type']) : '';
    $status = isset($_GET['status']) ? trim($_GET['status']) : '';
    $featured_only = isset($_GET['featured']) ? ($_GET['featured'] === '1') : FALSE;
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
    $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;

    // Try to fetch from database
    try {
        $query = "SELECT p.*, a.agency_name, u.name as owner_name FROM properties p 
                  LEFT JOIN agents a ON p.agent_id = a.id 
                  LEFT JOIN users u ON p.owner_id = u.id 
                  WHERE p.is_active = TRUE";

        if ($city) {
            $city = $conn->real_escape_string($city);
            $query .= " AND p.city LIKE '%$city%'";
        }
        if ($type) {
            $type = $conn->real_escape_string($type);
            $query .= " AND p.property_type = '$type'";
        }
        if ($status) {
            $status = $conn->real_escape_string($status);
            $query .= " AND p.status = '$status'";
        }
        if ($min_price > 0) {
            $query .= " AND p.price >= $min_price";
        }
        if ($max_price < PHP_INT_MAX) {
            $query .= " AND p.price <= $max_price";
        }
        if ($featured_only) {
            $query .= " AND p.featured = TRUE";
        }

        $query .= " ORDER BY p.created_at DESC LIMIT $limit OFFSET $offset";

        $result = $conn->query($query);
    } catch (Exception $e) {
        // Database error, use mock data
        $result = false;
    }
    
    if ($result) {
        $properties = array();
        while ($row = $result->fetch_assoc()) {
            // Get property images
            $img_result = $conn->query("SELECT image_url FROM property_images WHERE property_id = {$row['id']} ORDER BY is_primary DESC LIMIT 5");
            $images = array();
            while ($img = $img_result->fetch_assoc()) {
                $images[] = $img['image_url'];
            }
            $row['images'] = $images;
            
            // Get property documents
            $doc_result = $conn->query("SELECT id, document_url, document_name, document_type, file_size, mime_type, created_at FROM property_documents WHERE property_id = {$row['id']} ORDER BY created_at DESC");
            $documents = array();
            while ($doc = $doc_result->fetch_assoc()) {
                $documents[] = $doc;
            }
            $row['documents'] = $documents;
            
            $properties[] = $row;
        }
        echo json_encode(['success' => true, 'properties' => $properties, 'count' => count($properties)]);
    } else {
        // Return mock properties as fallback
        echo json_encode(['success' => true, 'properties' => array_values($mock_properties), 'count' => count($mock_properties)]);
    }
}

// Add new property (POST)
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if this is a multipart form data request (for file uploads)
    if (isset($_FILES['images'])) {
        // Handle multipart form data with file uploads
        if (!isset($_POST['title']) || !isset($_POST['price']) || !isset($_POST['address']) || !isset($_POST['city'])) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            exit;
        }

        $title = $conn->real_escape_string($_POST['title']);
        $description = isset($_POST['description']) ? $conn->real_escape_string($_POST['description']) : '';
        $owner_id = isset($_POST['owner_id']) ? intval($_POST['owner_id']) : NULL;
        $agent_id = isset($_POST['agent_id']) ? intval($_POST['agent_id']) : NULL;
        $property_type = isset($_POST['property_type']) ? $conn->real_escape_string($_POST['property_type']) : 'house';
        $status = isset($_POST['status']) ? $conn->real_escape_string($_POST['status']) : 'available';
        $price = floatval($_POST['price']);
        $address = $conn->real_escape_string($_POST['address']);
        $city = $conn->real_escape_string($_POST['city']);
        $state = isset($_POST['state']) ? $conn->real_escape_string($_POST['state']) : NULL;
        $zip_code = isset($_POST['zip_code']) ? $conn->real_escape_string($_POST['zip_code']) : NULL;
        $country = isset($_POST['country']) ? $conn->real_escape_string($_POST['country']) : NULL;
        $bedrooms = isset($_POST['bedrooms']) ? intval($_POST['bedrooms']) : NULL;
        $bathrooms = isset($_POST['bathrooms']) ? floatval($_POST['bathrooms']) : NULL;
        $square_feet = isset($_POST['square_feet']) ? intval($_POST['square_feet']) : NULL;
        $year_built = isset($_POST['year_built']) ? intval($_POST['year_built']) : NULL;
        $thumbnail = NULL; // Will be set from uploaded images
        $features = isset($_POST['features']) ? json_encode($_POST['features']) : NULL;
        $amenities = isset($_POST['amenities']) ? json_encode($_POST['amenities']) : NULL;

        // Additional fields from the form
        $lot_size_sqft = isset($_POST['lot_size_sqft']) ? intval($_POST['lot_size_sqft']) : NULL;
        $furnishing = isset($_POST['furnishing']) ? $conn->real_escape_string($_POST['furnishing']) : 'unfurnished';
        $parking = isset($_POST['parking']) ? $conn->real_escape_string($_POST['parking']) : 'none';
        $facing = isset($_POST['facing']) ? $conn->real_escape_string($_POST['facing']) : NULL;
        $floor_number = isset($_POST['floor_number']) ? intval($_POST['floor_number']) : NULL;
        $total_floors = isset($_POST['total_floors']) ? intval($_POST['total_floors']) : NULL;
        $possession_status = isset($_POST['possession_status']) ? $conn->real_escape_string($_POST['possession_status']) : 'ready_to_move';
        $rera_registered = isset($_POST['rera_registered']) ? ($_POST['rera_registered'] === 'true' ? 1 : 0) : 0;

        $stmt = $conn->prepare("INSERT INTO properties 
            (title, description, owner_id, agent_id, property_type, status, price, address, city, state, zip_code, country, 
             bedrooms, bathrooms, square_feet, year_built, thumbnail_image, features, amenities, lot_size_sqft, furnishing, 
             parking, facing, floor_number, total_floors, possession_status, rera_registered) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("ssiissdssssiiddissssisssiii", $title, $description, $owner_id, $agent_id, $property_type, $status, 
            $price, $address, $city, $state, $zip_code, $country, $bedrooms, $bathrooms, $square_feet, $year_built, $thumbnail, 
            $features, $amenities, $lot_size_sqft, $furnishing, $parking, $facing, $floor_number, $total_floors, $possession_status, $rera_registered);

        if ($stmt->execute()) {
            $property_id = $stmt->insert_id;
            
            // Handle image uploads
            $upload_dir = '../uploads/properties/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $uploaded_images = [];
            if (isset($_FILES['images'])) {
                $files = $_FILES['images'];
                $file_count = count($files['name']);
                
                for ($i = 0; $i < $file_count; $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $file_name = basename($files['name'][$i]);
                        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                        
                        // Validate file type
                        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                        if (!in_array($file_ext, $allowed_types)) {
                            continue; // Skip invalid file types
                        }
                        
                        // Generate unique filename
                        $unique_name = uniqid('prop_' . $property_id . '_') . '.' . $file_ext;
                        $file_path = $upload_dir . $unique_name;
                        
                        if (move_uploaded_file($files['tmp_name'][$i], $file_path)) {
                            $image_url = 'uploads/properties/' . $unique_name;
                            $is_primary = ($i === 0) ? 1 : 0; // First image is primary
                            
                            // Insert image record
                            $img_stmt = $conn->prepare("INSERT INTO property_images (property_id, image_url, is_primary, sort_order) VALUES (?, ?, ?, ?)");
                            $img_stmt->bind_param("isii", $property_id, $image_url, $is_primary, $i);
                            $img_stmt->execute();
                            $img_stmt->close();
                            
                            $uploaded_images[] = $image_url;
                            
                            // Set thumbnail if this is the first image
                            if ($i === 0) {
                                $conn->query("UPDATE properties SET thumbnail_image = '$image_url' WHERE id = $property_id");
                            }
                        }
                    }
                }
                
                // Handle document uploads
                $uploaded_documents = [];
                if (isset($_FILES['documents'])) {
                    $doc_files = $_FILES['documents'];
                    $doc_count = count($doc_files['name']);
                    
                    for ($i = 0; $i < $doc_count; $i++) {
                        if ($doc_files['error'][$i] === UPLOAD_ERR_OK) {
                            $file_name = basename($doc_files['name'][$i]);
                            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                            
                            // Validate file type
                            $allowed_types = ['pdf', 'doc', 'docx'];
                            if (!in_array($file_ext, $allowed_types)) {
                                continue; // Skip invalid file types
                            }
                            
                            // Check file size (max 10MB)
                            if ($doc_files['size'][$i] > 10 * 1024 * 1024) {
                                continue; // Skip files larger than 10MB
                            }
                            
                            // Generate unique filename
                            $unique_name = uniqid('prop_doc_' . $property_id . '_') . '.' . $file_ext;
                            $file_path = $upload_dir . $unique_name;
                            
                            if (move_uploaded_file($doc_files['tmp_name'][$i], $file_path)) {
                                $document_url = 'uploads/properties/' . $unique_name;
                                $mime_type = $doc_files['type'][$i];
                                $file_size = $doc_files['size'][$i];
                                
                                // Determine document type based on filename or content
                                $document_type = 'other';
                                if (stripos($file_name, 'title') !== false || stripos($file_name, 'deed') !== false) {
                                    $document_type = 'title_deed';
                                } elseif (stripos($file_name, 'rera') !== false) {
                                    $document_type = 'rera_certificate';
                                } elseif (stripos($file_name, 'tax') !== false) {
                                    $document_type = 'tax_receipt';
                                } elseif (stripos($file_name, 'maintenance') !== false) {
                                    $document_type = 'maintenance_bill';
                                }
                                
                                // Insert document record
                                $doc_stmt = $conn->prepare("INSERT INTO property_documents (property_id, document_url, document_name, document_type, file_size, mime_type, uploaded_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
                                $doc_stmt->bind_param("isssisi", $property_id, $document_url, $file_name, $document_type, $file_size, $mime_type, $owner_id);
                                $doc_stmt->execute();
                                $doc_stmt->close();
                                
                                $uploaded_documents[] = [
                                    'url' => $document_url,
                                    'name' => $file_name,
                                    'type' => $document_type
                                ];
                            }
                        }
                    }
                }
            }
            
            echo json_encode(['success' => true, 'message' => 'Property added successfully', 'property_id' => $property_id, 'images' => $uploaded_images, 'documents' => $uploaded_documents]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add property: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        // Handle JSON data (legacy support)
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['title']) || !isset($data['price']) || !isset($data['address']) || !isset($data['city'])) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            exit;
        }

        $title = $conn->real_escape_string($data['title']);
        $description = isset($data['description']) ? $conn->real_escape_string($data['description']) : '';
        $owner_id = isset($data['owner_id']) ? intval($data['owner_id']) : NULL;
        $agent_id = isset($data['agent_id']) ? intval($data['agent_id']) : NULL;
        $property_type = isset($data['property_type']) ? $conn->real_escape_string($data['property_type']) : 'house';
        $status = isset($data['status']) ? $conn->real_escape_string($data['status']) : 'available';
        $price = floatval($data['price']);
        $address = $conn->real_escape_string($data['address']);
        $city = $conn->real_escape_string($data['city']);
        $state = isset($data['state']) ? $conn->real_escape_string($data['state']) : NULL;
        $zip_code = isset($data['zip_code']) ? $conn->real_escape_string($data['zip_code']) : NULL;
        $country = isset($data['country']) ? $conn->real_escape_string($data['country']) : NULL;
        $bedrooms = isset($data['bedrooms']) ? intval($data['bedrooms']) : NULL;
        $bathrooms = isset($data['bathrooms']) ? floatval($data['bathrooms']) : NULL;
        $square_feet = isset($data['square_feet']) ? intval($data['square_feet']) : NULL;
        $year_built = isset($data['year_built']) ? intval($data['year_built']) : NULL;
        $thumbnail = isset($data['thumbnail_image']) ? $conn->real_escape_string($data['thumbnail_image']) : NULL;
        $features = isset($data['features']) ? json_encode($data['features']) : NULL;
        $amenities = isset($data['amenities']) ? json_encode($data['amenities']) : NULL;

        $stmt = $conn->prepare("INSERT INTO properties 
            (title, description, owner_id, agent_id, property_type, status, price, address, city, state, zip_code, country, 
             bedrooms, bathrooms, square_feet, year_built, thumbnail_image, features, amenities) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("ssiissdssssiiddisss", $title, $description, $owner_id, $agent_id, $property_type, $status, 
            $price, $address, $city, $state, $zip_code, $country, $bedrooms, $bathrooms, $square_feet, $year_built, $thumbnail, $features, $amenities);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Property added successfully', 'property_id' => $stmt->insert_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add property: ' . $stmt->error]);
        }
        $stmt->close();
    }
}

$conn->close();
?>
