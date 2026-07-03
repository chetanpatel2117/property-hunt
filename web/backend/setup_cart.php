<?php
require_once 'config.php';

// Create shopping_cart table if it doesn't exist
$create_cart_table = "
CREATE TABLE IF NOT EXISTS `shopping_cart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `property_id` INT NOT NULL,
  `quantity` INT DEFAULT 1,
  `price` DECIMAL(15, 2) NOT NULL,
  `added_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_property` (`property_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if ($conn->query($create_cart_table)) {
    echo json_encode(['success' => true, 'message' => 'Shopping cart table created successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to create table: ' . $conn->error]);
}

$conn->close();
?>