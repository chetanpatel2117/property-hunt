<?php
require_once 'config.php';

// Check all agent users
echo "All users with role='agent':" . PHP_EOL;
$result = $conn->query("SELECT id, name, email, phone FROM users WHERE role = 'agent'");

if ($result) {
    echo "Total: " . $result->num_rows . PHP_EOL . PHP_EOL;
    while ($row = $result->fetch_assoc()) {
        echo $row['name'] . " (" . $row['email'] . ") - " . $row['phone'] . PHP_EOL;
    }
} else {
    echo "Error: " . $conn->error . PHP_EOL;
}

$conn->close();
?>