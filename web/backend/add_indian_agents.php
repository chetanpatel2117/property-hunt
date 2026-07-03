<?php
require_once 'config.php';

// Simple agents list for India
$agents = [
    ['Priya Sharma', 'priya.sharma@realestate.com', '+91-9876543210', 'Sharma Realty Group', 'Mumbai', 'Maharashtra', '400050', 8, 4.8, 127, 45],
    ['Rajesh Kumar', 'rajesh.kumar@homelistings.com', '+91-9876543211', 'Kumar Properties', 'Delhi', 'Delhi', '110001', 12, 4.6, 89, 32],
    ['Anjali Patel', 'anjali.patel@dreamhomes.com', '+91-9876543212', 'Patel Dream Homes', 'Ahmedabad', 'Gujarat', '380015', 6, 4.9, 156, 67],
    ['Neha Gupta', 'neha.gupta@remax.com', '+91-9876543214', 'Gupta Remax Solutions', 'Chennai', 'Tamil Nadu', '600002', 10, 4.5, 145, 58],
    ['Suresh Malhotra', 'suresh.malhotra@homesearchindia.com', '+91-9876543215', 'Malhotra Home Search', 'Lucknow', 'Uttar Pradesh', '226001', 18, 4.8, 198, 76],
    ['Vikram Singh', 'vikram.singh@cityproperties.com', '+91-9876543213', 'Singh City Properties', 'Bangalore', 'Karnataka', '560001', 15, 4.7, 203, 89]
];

$success = 0;
$skipped = 0;

foreach ($agents as $row) {
    list($name, $email, $phone, $agency, $city, $state, $pincode, $exp, $rating, $sales, $props) = $row;
    
    // Check if exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check && $check->num_rows > 0) {
        $skipped++;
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
                 VALUES ($user_id, '$agency', '$city', '$state', '$pincode', $exp, $rating, $sales, $props, 1, 1)";
        
        if ($conn->query($sql2)) {
            $success++;
            echo "✓ $name ($city, $state)" . PHP_EOL;
        }
    }
}

echo PHP_EOL . "✓ Added: $success agents | ⊘ Skipped: $skipped" . PHP_EOL;
$conn->close();
?>