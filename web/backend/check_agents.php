<?php
require_once 'config.php';

// Check agents
$result = $conn->query('SELECT u.id, u.name, u.email, u.phone, a.agency_name, a.office_city, a.office_state, a.experience_years, a.rating FROM users u JOIN agents a ON u.id = a.user_id');

if ($result->num_rows > 0) {
    echo "Total agents in database: " . $result->num_rows . PHP_EOL . PHP_EOL;
    while ($row = $result->fetch_assoc()) {
        echo "Agent: " . $row['name'] . PHP_EOL;
        echo "  Email: " . $row['email'] . PHP_EOL;
        echo "  Phone: " . $row['phone'] . PHP_EOL;
        echo "  Agency: " . $row['agency_name'] . PHP_EOL;
        echo "  City: " . $row['office_city'] . ", State: " . $row['office_state'] . PHP_EOL;
        echo "  Experience: " . $row['experience_years'] . " years | Rating: " . $row['rating'] . PHP_EOL;
        echo "---" . PHP_EOL;
    }
} else {
    echo "No agents found" . PHP_EOL;
}

$conn->close();
?>