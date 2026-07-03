<?php
require_once 'config.php';

// Enhanced demo agents data for India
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
        'rating' => 4.8,
        'is_verified' => true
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
        'rating' => 4.6,
        'is_verified' => true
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
        'rating' => 4.9,
        'is_verified' => true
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
        'rating' => 4.7,
        'is_verified' => true
    ],
    [
        'name' => 'Neha Gupta',
        'email' => 'neha.gupta@remax.com',
        'phone' => '+91-9876543214',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'avatar_url' => 'https://images.unsplash.com/photo-1517253736292-add2eef3b9ff?w=400&h=400&fit=crop&crop=face',
        'agency_name' => 'Gupta Remax Solutions',
        'agency_type' => 'brokerage',
        'experience_years' => 10,
        'specialization' => 'Affordable Housing',
        'license_number' => 'REA567890',
        'rera_number' => 'RERA-TN-56789',
        'office_phone' => '+91-44-76543210',
        'office_address' => '654 Anna Salai, Chennai, Tamil Nadu',
        'office_city' => 'Chennai',
        'office_state' => 'Tamil Nadu',
        'office_pincode' => '600002',
        'service_areas' => json_encode(['Chennai', 'Coimbatore', 'Madurai']),
        'languages_spoken' => json_encode(['english', 'hindi', 'tamil']),
        'total_sales' => 145,
        'total_properties' => 58,
        'rating' => 4.5,
        'is_verified' => true
    ],
    [
        'name' => 'Suresh Malhotra',
        'email' => 'suresh.malhotra@homesearchindia.com',
        'phone' => '+91-9876543215',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'avatar_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop&crop=face',
        'agency_name' => 'Malhotra Home Search',
        'agency_type' => 'builder',
        'experience_years' => 18,
        'specialization' => 'Residential Projects',
        'license_number' => 'REA678901',
        'rera_number' => 'RERA-UP-67890',
        'office_phone' => '+91-11-65432109',
        'office_address' => '987 Civil Lines, Lucknow, Uttar Pradesh',
        'office_city' => 'Lucknow',
        'office_state' => 'Uttar Pradesh',
        'office_pincode' => '226001',
        'service_areas' => json_encode(['Lucknow', 'Kanpur', 'Agra']),
        'languages_spoken' => json_encode(['english', 'hindi', 'urdu']),
        'total_sales' => 198,
        'total_properties' => 76,
        'rating' => 4.8,
        'is_verified' => true
    ]
];

$success_count = 0;
$error_messages = [];

foreach ($demo_agents as $agent_data) {
    // Check if user already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $agent_data['email']);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $check->close();
        continue; // Skip if already exists
    }
    $check->close();

    // Insert user first
    $user_stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, avatar_url, role, is_verified) VALUES (?, ?, ?, ?, ?, 'agent', ?)");
    $is_verified = 1;
    $user_stmt->bind_param("sssssi", $agent_data['name'], $agent_data['email'], $agent_data['password'], $agent_data['phone'], $agent_data['avatar_url'], $is_verified);

    if ($user_stmt->execute()) {
        $user_id = $conn->insert_id;

        // Insert agent details with all fields
        $agent_stmt = $conn->prepare("INSERT INTO agents (user_id, rera_number, agency_name, agency_type, experience_years, specialization, license_number, service_areas, languages_spoken, office_phone, office_address, office_city, office_state, office_pincode, rating, total_sales, total_properties, is_verified, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $is_verified_agent = 1;
        $is_active = 1;
        
        $agent_stmt->bind_param(
            "issssssssssssdiii",
            $user_id,
            $agent_data['rera_number'],
            $agent_data['agency_name'],
            $agent_data['agency_type'],
            $agent_data['experience_years'],
            $agent_data['specialization'],
            $agent_data['license_number'],
            $agent_data['service_areas'],
            $agent_data['languages_spoken'],
            $agent_data['office_phone'],
            $agent_data['office_address'],
            $agent_data['office_city'],
            $agent_data['office_state'],
            $agent_data['office_pincode'],
            $agent_data['rating'],
            $agent_data['total_sales'],
            $agent_data['total_properties'],
            $is_verified_agent,
            $is_active
        );

        if ($agent_stmt->execute()) {
            $success_count++;
            echo "✓ Inserted: {$agent_data['name']} ({$agent_data['office_city']}, {$agent_data['office_state']})" . PHP_EOL;
        } else {
            $error_messages[] = "Failed to insert agent {$agent_data['name']}: " . $agent_stmt->error;
            echo "✗ {$agent_data['name']}: " . $agent_stmt->error . PHP_EOL;
        }
        $agent_stmt->close();
    } else {
        $error_messages[] = "Failed to insert user {$agent_data['name']}: " . $user_stmt->error;
        echo "✗ {$agent_data['name']}: " . $user_stmt->error . PHP_EOL;
    }
    $user_stmt->close();
}

echo PHP_EOL . "Total agents inserted: " . $success_count . PHP_EOL;

$conn->close();
?>