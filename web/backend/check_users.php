<?php
require_once 'config.php';

$result = $conn->query('SELECT id, name, email FROM users');
echo "Users in database:\n";
while($row = $result->fetch_assoc()) {
    echo $row['id'] . ': ' . $row['name'] . ' (' . $row['email'] . ")\n";
}
$conn->close();
?>