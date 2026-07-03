<?php
require_once 'config.php';

// Test property data
$test_property = [
    'title' => 'Test Property - Beautiful Apartment',
    'description' => 'This is a test property for demonstration purposes.',
    'property_type' => 'apartment',
    'status' => 'available',
    'price' => 5000000,
    'address' => '123 Test Street, Test City',
    'city' => 'Mumbai',
    'state' => 'Maharashtra',
    'zip_code' => '400001',
    'country' => 'India',
    'bedrooms' => 2,
    'bathrooms' => 2,
    'square_feet' => 1200,
    'furnishing' => 'semifurnished',
    'parking' => 'covered',
    'rera_registered' => 1,
    'features' => json_encode(['swimming_pool', 'gym', 'security']),
    'owner_id' => 2 // Using existing user ID
];

echo "Testing property insertion...\n";

// Insert property
$stmt = $conn->prepare("INSERT INTO properties 
    (title, description, owner_id, property_type, status, price, address, city, state, zip_code, country, 
     bedrooms, bathrooms, square_feet, furnishing, parking, rera_registered, features) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "sisssdsssssiidssis",
    $test_property['title'],
    $test_property['description'],
    $test_property['owner_id'],
    $test_property['property_type'],
    $test_property['status'],
    $test_property['price'],
    $test_property['address'],
    $test_property['city'],
    $test_property['state'],
    $test_property['zip_code'],
    $test_property['country'],
    $test_property['bedrooms'],
    $test_property['bathrooms'],
    $test_property['square_feet'],
    $test_property['furnishing'],
    $test_property['parking'],
    $test_property['rera_registered'],
    $test_property['features']
);

if ($stmt->execute()) {
    $property_id = $stmt->insert_id;
    echo "✓ Property inserted successfully! ID: $property_id\n";
    
    // Test retrieving the property
    $result = $conn->query("SELECT p.*, u.name as owner_name FROM properties p LEFT JOIN users u ON p.owner_id = u.id WHERE p.id = $property_id");
    if ($result && $result->num_rows > 0) {
        $property = $result->fetch_assoc();
        echo "\nProperty Details:\n";
        echo "- Title: " . $property['title'] . "\n";
        echo "- Price: ₹" . number_format($property['price']) . "\n";
        echo "- City: " . $property['city'] . "\n";
        echo "- Owner: " . $property['owner_name'] . "\n";
        echo "- Status: " . $property['status'] . "\n";
    }
} else {
    echo "✗ Failed to insert property: " . $stmt->error . "\n";
}

$stmt->close();
$conn->close();
?>