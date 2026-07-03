<?php
require_once 'config.php';

// Demo agents data
$demo_agents = [
    [
        'name' => 'Priya Sharma',
        'email' => 'priya.sharma@realestate.com',
        'phone' => '+91-9876543210',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'avatar_url' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=400&h=400&fit=crop&crop=face',
        'agency_name' => 'Sharma Realty Group',
        'agency_type' => 'brokerage',
        'experience_years' => 8,
        'specialization' => 'Luxury Apartments',
        'license_number' => 'REA123456',
        'rera_number' => 'RERA-MH-12345',
        'office_phone' => '+91-22-98765432',
        'office_address' => '123 Bandra West, Mumbai, Maharashtra',
        'office_city' => 'Mumbai',
        'office_state' => 'Maharashtra',
        'office_pincode' => '400050',
        'service_areas' => json_encode(['Mumbai', 'Thane', 'Navi Mumbai']),
        'languages_spoken' => json_encode(['english', 'hindi', 'marathi']),
        'total_sales' => 127,
        'total_properties' => 45,
        'rating' => 4.8
    ],
    [
        'name' => 'Rajesh Kumar',
        'email' => 'rajesh.kumar@homelistings.com',
        'phone' => '+91-9876543211',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face',
        'agency_name' => 'Kumar Properties',
        'agency_type' => 'individual',
        'experience_years' => 12,
        'specialization' => 'Commercial Properties',
        'license_number' => 'REA234567',
        'rera_number' => 'RERA-DL-23456',
        'office_phone' => '+91-11-87654321',
        'office_address' => '456 Connaught Place, New Delhi',
        'office_city' => 'Delhi',
        'office_state' => 'Delhi',
        'office_pincode' => '110001',
        'service_areas' => json_encode(['Delhi', 'Gurgaon', 'Noida']),
        'languages_spoken' => json_encode(['english', 'hindi']),
        'total_sales' => 89,
        'total_properties' => 32,
        'rating' => 4.6
    ],
    [
        'name' => 'Anjali Patel',
        'email' => 'anjali.patel@dreamhomes.com',
        'phone' => '+91-9876543212',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'avatar_url' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&h=400&fit=crop&crop=face',
        'agency_name' => 'Patel Dream Homes',
        'agency_type' => 'brokerage',
        'experience_years' => 6,
        'specialization' => 'Residential Properties',
        'license_number' => 'REA345678',
        'rera_number' => 'RERA-GJ-34567',
        'office_phone' => '+91-79-76543210',
        'office_address' => '789 Satellite Road, Ahmedabad, Gujarat',
        'office_city' => 'Ahmedabad',
        'office_state' => 'Gujarat',
        'office_pincode' => '380015',
        'service_areas' => json_encode(['Ahmedabad', 'Vadodara', 'Surat']),
        'languages_spoken' => json_encode(['english', 'hindi', 'gujarati']),
        'total_sales' => 156,
        'total_properties' => 67,
        'rating' => 4.9
    ],
    [
        'name' => 'Vikram Singh',
        'email' => 'vikram.singh@cityproperties.com',
        'phone' => '+91-9876543213',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'avatar_url' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop&crop=face',
        'agency_name' => 'Singh City Properties',
        'agency_type' => 'developer',
        'experience_years' => 15,
        'specialization' => 'Premium Villas',
        'license_number' => 'REA456789',
        'rera_number' => 'RERA-KA-45678',
        'office_phone' => '+91-80-65432109',
        'office_address' => '321 MG Road, Bangalore, Karnataka',
        'office_city' => 'Bangalore',
        'office_state' => 'Karnataka',
        'office_pincode' => '560001',
        'service_areas' => json_encode(['Bangalore', 'Mysore', 'Mangalore']),
        'languages_spoken' => json_encode(['english', 'hindi', 'kannada']),
        'total_sales' => 203,
        'total_properties' => 89,
        'rating' => 4.7
    ]
];

$success_count = 0;
$error_messages = [];

foreach ($demo_agents as $agent_data) {
    // Insert user first
    $user_stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, avatar_url, role, is_verified) VALUES (?, ?, ?, ?, ?, 'agent', TRUE)");
    $user_stmt->bind_param("sssss", $agent_data['name'], $agent_data['email'], $agent_data['password'], $agent_data['phone'], $agent_data['avatar_url']);

    if ($user_stmt->execute()) {
        $user_id = $conn->insert_id;

        // Insert agent details
        $agent_stmt = $conn->prepare("INSERT INTO agents (user_id, license_number, agency_name, experience_years, specialization, office_phone, total_sales, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $rating = rand(35, 50) / 10; // Random rating between 3.5-5.0
        $agent_stmt->bind_param("ississid", $user_id, $agent_data['license_number'], $agent_data['agency_name'], $agent_data['experience_years'], $agent_data['specialization'], $agent_data['office_phone'], $agent_data['total_sales'], $rating);

        if ($agent_stmt->execute()) {
            $success_count++;
        } else {
            $error_messages[] = "Failed to insert agent for {$agent_data['name']}: " . $agent_stmt->error;
        }
        $agent_stmt->close();
    } else {
        $error_messages[] = "Failed to insert user {$agent_data['name']}: " . $user_stmt->error;
    }
    $user_stmt->close();
}

echo json_encode([
    'success' => $success_count > 0,
    'message' => "Inserted $success_count demo agents successfully",
    'errors' => $error_messages
]);

$conn->close();
?>