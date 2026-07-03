<?php
require_once 'config.php';

// Check how many properties exist
$result = $conn->query('SELECT COUNT(*) as count FROM properties');
$row = $result->fetch_assoc();
echo "Total properties in database: " . $row['count'] . PHP_EOL;

// Show first 5 properties
$result = $conn->query('SELECT id, title, status, price FROM properties LIMIT 5');
if ($result->num_rows > 0) {
    echo "\nFirst properties:" . PHP_EOL;
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . ", Title: " . $row['title'] . ", Status: " . $row['status'] . ", Price: " . $row['price'] . PHP_EOL;
    }
}

$conn->close();
?>