<?php
require_once 'config.php';

// Test the properties API
echo "Testing Properties API...\n";

// Simulate GET request to api_properties.php
$query = "SELECT p.*, a.agency_name, u.name as owner_name FROM properties p
          LEFT JOIN agents a ON p.agent_id = a.id
          LEFT JOIN users u ON p.owner_id = u.id
          WHERE p.is_active = TRUE
          ORDER BY p.created_at DESC LIMIT 10";

$result = $conn->query($query);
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

    echo "✓ Found " . count($properties) . " properties:\n\n";
    foreach ($properties as $prop) {
        echo "- ID: {$prop['id']}, Title: {$prop['title']}, Price: ₹" . number_format($prop['price']) . ", City: {$prop['city']}\n";
    }

    // Output JSON format
    echo "\nJSON Response:\n";
    echo json_encode(['success' => true, 'properties' => $properties, 'count' => count($properties)], JSON_PRETTY_PRINT);
} else {
    echo "✗ Query failed: " . $conn->error . "\n";
}

$conn->close();
?>