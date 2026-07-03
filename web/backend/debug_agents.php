<?php
require_once 'config.php';

// Check agents table
echo "Checking agents table records:" . PHP_EOL;
$result = $conn->query("SELECT user_id, agency_name, office_city FROM agents");

if ($result) {
    echo "Total agent records: " . $result->num_rows . PHP_EOL;
    while ($row = $result->fetch_assoc()) {
        echo "User ID: " . $row['user_id'] . ", Agency: " . $row['agency_name'] . ", City: " . $row['office_city'] . PHP_EOL;
    }
} else {
    echo "Error: " . $conn->error . PHP_EOL;
}

echo PHP_EOL . "Checking for Neha & Suresh in agents table:" . PHP_EOL;
$result = $conn->query("SELECT u.name, u.email, a.agency_name, a.office_city FROM users u LEFT JOIN agents a ON u.id = a.user_id WHERE u.role = 'agent' AND u.email IN ('neha.gupta@remax.com', 'suresh.malhotra@homesearchindia.com')");

while ($row = $result->fetch_assoc()) {
    echo $row['name'] . " - Agency: " . ($row['agency_name'] ?: 'NO AGENT RECORD') . ", City: " . ($row['office_city'] ?: 'N/A') . PHP_EOL;
}

$conn->close();
?>