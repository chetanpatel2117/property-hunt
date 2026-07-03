<?php
// Simulate GET request to test API
$_GET['id'] = 1;
$_SERVER['REQUEST_METHOD'] = 'GET';

require_once 'api_properties.php';
?>
