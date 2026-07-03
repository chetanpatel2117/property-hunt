<?php
require_once 'config.php';

// Update existing agents with city/state info
$updates = [
    ['priya.sharma@realestate.com', 'Mumbai', 'Maharashtra', '400050'],
    ['rajesh.kumar@homelistings.com', 'Delhi', 'Delhi', '110001'],
    ['anjali.patel@dreamhomes.com', 'Ahmedabad', 'Gujarat', '380015'],
    ['vikram.singh@cityproperties.com', 'Bangalore', 'Karnataka', '560001']
];

echo "Updating existing agents..." . PHP_EOL;
foreach ($updates as $update) {
    list($email, $city, $state, $pin) = $update;
    $sql = "UPDATE agents a JOIN users u ON a.user_id = u.id 
            SET a.office_city = '$city', a.office_state = '$state', a.office_pincode = '$pin' 
            WHERE u.email = '$email'";
    if ($conn->query($sql)) {
        echo "✓ Updated $email to $city, $state" . PHP_EOL;
    }
}

// Add missing agents
$missing = [
    ['Neha Gupta', 'neha.gupta@remax.com', '+91-9876543214', 'Gupta Remax Solutions', 'Chennai', 'Tamil Nadu', '600002', 10, 4.5, 145, 58],
    ['Suresh Malhotra', 'suresh.malhotra@homesearchindia.com', '+91-9876543215', 'Malhotra Home Search', 'Lucknow', 'Uttar Pradesh', '226001', 18, 4.8, 198, 76]
];

echo PHP_EOL . "Adding missing agents..." . PHP_EOL;
foreach ($missing as $row) {
    list($name, $email, $phone, $agency, $city, $state, $pin, $exp, $rating, $sales, $props) = $row;
    
    // Check if exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check && $check->num_rows > 0) {
        echo "⊘ $name already exists" . PHP_EOL;
        continue;
    }
    
    // Insert user
    $pass = password_hash('password123', PASSWORD_DEFAULT);
    $pass_safe = $conn->real_escape_string($pass);
    $name_safe = $conn->real_escape_string($name);
    $email_safe = $conn->real_escape_string($email);
    
    $sql1 = "INSERT INTO users (name, email, password, phone, role, is_verified) VALUES ('$name_safe', '$email_safe', '$pass_safe', '$phone', 'agent', 1)";
    
    if ($conn->query($sql1)) {
        $user_id = $conn->insert_id;
        
        // Insert agent
        $sql2 = "INSERT INTO agents (user_id, agency_name, office_city, office_state, office_pincode, experience_years, rating, total_sales, total_properties, is_verified, is_active) 
                 VALUES ($user_id, '$agency', '$city', '$state', '$pin', $exp, $rating, $sales, $props, 1, 1)";
        
        if ($conn->query($sql2)) {
            echo "✓ Added $name ($city, $state)" . PHP_EOL;
        }
    }
}

$conn->close();
echo PHP_EOL . "Done!" . PHP_EOL;
?>