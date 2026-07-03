<?php
require_once 'config.php';

// Demo properties data based on the ones shown in index.html
$demo_properties = [
    [
        'title' => 'Modern white house with a pool and green lawn',
        'description' => 'Beautiful modern home with stunning pool and lush landscaping. Perfect for entertaining and family living.',
        'property_type' => 'house',
        'status' => 'available',
        'price' => 68000000, // ₹6.8 Cr
        'currency' => 'INR',
        'address' => '123 Luxury Lane',
        'city' => 'Mumbai',
        'state' => 'Maharashtra',
        'zip_code' => '400001',
        'country' => 'India',
        'bedrooms' => 3,
        'bathrooms' => 2,
        'square_feet' => 1800,
        'year_built' => 2020,
        'thumbnail_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA3diut6wkzFS5_CfXaSTvztV04g3tPrWT-M4ywOWTLY5ebq_J1HX4uqdBgulQnl7fK0KnmTH7D5SvptLG-AZHc09-1E3W70xO8VvB-bvEfM3KUyrIm-7MBK5LRRRrMpaC5AfxXDoly_-WlL_Z9RB71cUSx4rMpWn6w8l6_hh-uAJDSWxxd8A6R-1fbay3OOZcyfKDa2MM3X-3YzfZ8Y3rxmJXTGqd1zCcOagRVMjnDS7dmAYwWDvB7MNdnQuM6qddks63BVcVFTVJN',
        'featured' => true
    ],
    [
        'title' => 'Contemporary apartment interior with city view',
        'description' => 'Stunning contemporary apartment with breathtaking city views. Modern design with premium finishes.',
        'property_type' => 'apartment',
        'status' => 'available',
        'price' => 100000000, // ₹10 Cr
        'currency' => 'INR',
        'address' => '456 Sky Tower',
        'city' => 'Mumbai',
        'state' => 'Maharashtra',
        'zip_code' => '400002',
        'country' => 'India',
        'bedrooms' => 4,
        'bathrooms' => 3,
        'square_feet' => 2400,
        'year_built' => 2021,
        'thumbnail_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB33oPDbhFdboj5jxDPj4ahhxRnS2mniAbWkjgmG9Py3Wa5JGpdIpXT9pZveFQQt7XTW7_q8st-e_nheBskLsLI9LqsyfVTLrANrx38oAyM2K4gAKANvjHMQe9VPS1Dj8OU6whMucpRPKBmdZJ40xReY9z8ecL5UdCOp-yc1HHkBzeZ4xElesHfjsgs8WG7kz12zfD4rtRvRmGOkthyhp-hoUbt6vEFJaR5d2QTtjYc9pb_A8U0j5JZzcdLWptUPq3eQaVSWyk5B9Vp',
        'featured' => true
    ],
    [
        'title' => 'Suburban family home with a garden',
        'description' => 'Charming family home in a quiet suburban neighborhood with beautiful garden and modern amenities.',
        'property_type' => 'house',
        'status' => 'available',
        'price' => 12000000, // ₹1.2 L (monthly rent)
        'currency' => 'INR',
        'address' => '789 Garden Street',
        'city' => 'Bangalore',
        'state' => 'Karnataka',
        'zip_code' => '560001',
        'country' => 'India',
        'bedrooms' => 2,
        'bathrooms' => 2,
        'square_feet' => 1100,
        'year_built' => 2019,
        'thumbnail_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC0lUMh7CfnboTy4AZq6bWe5kR_R8szfu_hg-5oBN1cJ0oErOZ3PP04BRX-TW9rFxNKv9g1ygmLoYIyETqkJ4TdIqfXPqgLyJOhcSDuSthJlLCEWEwuE4Mbmc8s6TBWj1lUCHxSMHeL_2vFMmENO2Nc0OexQuM7r0NMZ5_mTDfTS1eElFfwqj7vZJbNtWNbHy9QWFauqdgKuaOC6qRQHh4U8R9qpJzFRo7vqyi8sREuimjPiwVrIkvmhTH3dOS2lCKLGwjxqtTerFJE',
        'featured' => true
    ],
    [
        'title' => 'Luxury villa with swimming pool',
        'description' => 'Exclusive luxury villa with private swimming pool, modern architecture, and premium location.',
        'property_type' => 'house',
        'status' => 'available',
        'price' => 45000000, // ₹4.5 Cr
        'currency' => 'INR',
        'address' => '321 Elite Boulevard',
        'city' => 'Delhi',
        'state' => 'Delhi',
        'zip_code' => '110001',
        'country' => 'India',
        'bedrooms' => 5,
        'bathrooms' => 4,
        'square_feet' => 3200,
        'year_built' => 2022,
        'thumbnail_image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=500&h=400&fit=crop',
        'featured' => true
    ],
    [
        'title' => 'Modern studio apartment',
        'description' => 'Stylish modern studio apartment in the heart of the city, perfect for young professionals.',
        'property_type' => 'apartment',
        'status' => 'available',
        'price' => 4500000, // ₹45 L
        'currency' => 'INR',
        'address' => '654 Urban Plaza',
        'city' => 'Hyderabad',
        'state' => 'Telangana',
        'zip_code' => '500001',
        'country' => 'India',
        'bedrooms' => 1,
        'bathrooms' => 1,
        'square_feet' => 650,
        'year_built' => 2023,
        'thumbnail_image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=500&h=400&fit=crop',
        'featured' => true
    ],
    [
        'title' => 'Beachfront property with ocean view',
        'description' => 'Spectacular beachfront property with stunning ocean views, perfect for luxury living by the sea.',
        'property_type' => 'house',
        'status' => 'available',
        'price' => 80000000, // ₹8 Cr
        'currency' => 'INR',
        'address' => '987 Ocean Drive',
        'city' => 'Goa',
        'state' => 'Goa',
        'zip_code' => '403001',
        'country' => 'India',
        'bedrooms' => 4,
        'bathrooms' => 3,
        'square_feet' => 2500,
        'year_built' => 2021,
        'thumbnail_image' => 'https://images.unsplash.com/photo-1570129477492-45dc003d2c26?w=500&h=400&fit=crop',
        'featured' => true
    ]
];

$stmt = $conn->prepare("INSERT INTO properties (title, description, property_type, status, price, currency, address, city, state, zip_code, country, bedrooms, bathrooms, square_feet, year_built, thumbnail_image, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$success_count = 0;
foreach ($demo_properties as $property) {
    $stmt->bind_param("ssssdsssssssiissi",
        $property['title'],
        $property['description'],
        $property['property_type'],
        $property['status'],
        $property['price'],
        $property['currency'],
        $property['address'],
        $property['city'],
        $property['state'],
        $property['zip_code'],
        $property['country'],
        $property['bedrooms'],
        $property['bathrooms'],
        $property['square_feet'],
        $property['year_built'],
        $property['thumbnail_image'],
        $property['featured']
    );

    if ($stmt->execute()) {
        $success_count++;
    }
}

$stmt->close();

echo json_encode([
    'success' => true,
    'message' => "Successfully inserted $success_count demo properties",
    'total_properties' => count($demo_properties)
]);

$conn->close();
?>