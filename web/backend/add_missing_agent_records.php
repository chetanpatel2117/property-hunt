<?php
require_once 'config.php';

// Add missing agent records for Neha & Suresh
$agents_to_add = [
    ['neha.gupta@remax.com', 'Gupta Remax Solutions', 'Chennai', 'Tamil Nadu', '600002', 10, 4.5, 145, 58],
    ['suresh.malhotra@homesearchindia.com', 'Malhotra Home Search', 'Lucknow', 'Uttar Pradesh', '226001', 18, 4.8, 198, 76]
];

echo "Adding missing agent records..." . PHP_EOL;

foreach ($agents_to_add as $agent) {
    list($email, $agency, $city, $state, $pin, $exp, $rating, $sales, $props) = $agent;
    
    // Get user ID
    $result = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if (!$result || $result->num_rows === 0) {
        echo "✗ User $email not found" . PHP_EOL;
        continue;
    }
    
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    
    // Insert agent
    $sql = "INSERT INTO agents (user_id, agency_name, office_city, office_state, office_pincode, experience_years, rating, total_sales, total_properties, is_verified, is_active) 
            VALUES ($user_id, '$agency', '$city', '$state', '$pin', $exp, $rating, $sales, $props, 1, 1)";
    
    if ($conn->query($sql)) {
        echo "✓ Added agent record for $email" . PHP_EOL;
    } else {
        echo "✗ Failed: " . $conn->error . PHP_EOL;
    }
}

$conn->close();
echo PHP_EOL . "Done!" . PHP_EOL;
?>