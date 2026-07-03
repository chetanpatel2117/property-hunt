-- Property Hunt Database Schema
-- Complete schema for dynamic property management platform in India

-- =====================================================
-- 1. USERS TABLE - Core User Accounts
-- =====================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20),
    `avatar_url` VARCHAR(500),
    `bio` TEXT,
    
    -- India-Specific Fields
    `pan_number` VARCHAR(20),
    `aadhar_number` VARCHAR(20),
    `gst_number` VARCHAR(20),
    `company_name` VARCHAR(255),
    
    -- Preferences
    `preferred_language` ENUM('english', 'hindi', 'marathi', 'gujarati', 'bengali', 'tamil', 'telugu', 'kannada') DEFAULT 'english',
    `preferred_currency` ENUM('INR', 'USD', 'EUR') DEFAULT 'INR',
    
    -- Status & Verification
    `role` ENUM('buyer', 'seller', 'agent', 'builder', 'investor') DEFAULT 'buyer',
    `is_verified` BOOLEAN DEFAULT FALSE,
    `is_active` BOOLEAN DEFAULT TRUE,
    
    -- Timestamps
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_email` (`email`),
    INDEX `idx_role` (`role`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. AGENTS TABLE - Extended Agent/Broker Profiles
-- =====================================================
CREATE TABLE IF NOT EXISTS `agents` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL UNIQUE,
    
    -- Agency Information
    `agency_name` VARCHAR(255),
    `agency_type` ENUM('individual', 'brokerage', 'developer', 'builder') DEFAULT 'individual',
    `agency_logo_url` VARCHAR(500),
    `website_url` VARCHAR(500),
    
    -- Credentials
    `license_number` VARCHAR(100),
    `rera_number` VARCHAR(100),
    `certifications` JSON,
    `awards` JSON,
    
    -- Details
    `specialization` VARCHAR(255),
    `experience_years` INT,
    `service_areas` JSON,
    `languages_spoken` JSON,
    
    -- Office Address
    `office_address` TEXT,
    `office_city` VARCHAR(100),
    `office_state` VARCHAR(100),
    `office_pincode` VARCHAR(10),
    `office_phone` VARCHAR(20),
    
    -- Profile Image
    `profile_image_url` VARCHAR(500),
    
    -- Social Media
    `social_media_links` JSON,
    
    -- Performance Metrics
    `rating` DECIMAL(3, 2) DEFAULT 0,
    `total_sales` INT DEFAULT 0,
    `total_properties` INT DEFAULT 0,
    
    -- Status
    `is_verified` BOOLEAN DEFAULT FALSE,
    `is_active` BOOLEAN DEFAULT TRUE,
    
    -- Timestamps
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_city` (`office_city`),
    INDEX `idx_state` (`office_state`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. PROPERTIES TABLE - Property Listings
-- =====================================================
CREATE TABLE IF NOT EXISTS `properties` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Ownership & Management
    `owner_id` INT NOT NULL,
    `agent_id` INT,
    
    -- Basic Information
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `property_type` ENUM('residential', 'commercial', 'land', 'industrial', 'mixed') NOT NULL,
    `status` ENUM('available', 'sold', 'rented', 'pending', 'inactive') DEFAULT 'available',
    `featured` BOOLEAN DEFAULT FALSE,
    
    -- Pricing
    `price` DECIMAL(15, 2) NOT NULL,
    `price_per_sqft` DECIMAL(10, 2),
    
    -- Location
    `address` TEXT NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `state` VARCHAR(100) NOT NULL,
    `zip_code` VARCHAR(10),
    `country` VARCHAR(100) DEFAULT 'India',
    `latitude` DECIMAL(10, 8),
    `longitude` DECIMAL(11, 8),
    
    -- Dimensions & Measurements
    `bedrooms` INT,
    `bathrooms` INT,
    `square_feet` DECIMAL(10, 2),
    `carpet_area_sqm` DECIMAL(10, 2),
    `super_area_sqm` DECIMAL(10, 2),
    `plot_size_sqft` DECIMAL(10, 2),
    
    -- Features & Amenities
    `furnishing` ENUM('unfurnished', 'semi-furnished', 'furnished') DEFAULT 'unfurnished',
    `parking_spaces` INT DEFAULT 0,
    `facing_direction` ENUM('north', 'south', 'east', 'west', 'northeast', 'northwest', 'southeast', 'southwest') DEFAULT 'north',
    `features` JSON,
    `amenities` JSON,
    
    -- India-Specific Fields
    `rera_registered` BOOLEAN DEFAULT FALSE,
    `possession_status` ENUM('ready', 'under-construction', 'resale') DEFAULT 'ready',
    `year_built` INT,
    
    -- Status
    `is_active` BOOLEAN DEFAULT TRUE,
    `is_verified` BOOLEAN DEFAULT FALSE,
    
    -- Timestamps
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`owner_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`agent_id`) REFERENCES `agents`(`id`) ON DELETE SET NULL,
    INDEX `idx_city` (`city`),
    INDEX `idx_state` (`state`),
    INDEX `idx_price` (`price`),
    INDEX `idx_status` (`status`),
    INDEX `idx_featured` (`featured`),
    INDEX `idx_created_at` (`created_at`),
    INDEX `idx_property_type` (`property_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. PROPERTY IMAGES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `property_images` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `property_id` INT NOT NULL,
    `image_url` VARCHAR(500) NOT NULL,
    `image_alt_text` VARCHAR(255),
    `is_primary` BOOLEAN DEFAULT FALSE,
    `display_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE,
    INDEX `idx_property` (`property_id`),
    INDEX `idx_is_primary` (`is_primary`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. PROPERTY DOCUMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `property_documents` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `property_id` INT NOT NULL,
    `document_name` VARCHAR(255) NOT NULL,
    `document_type` ENUM('deed', 'rera_certificate', 'tax_receipt', 'survey', 'other') DEFAULT 'other',
    `document_url` VARCHAR(500) NOT NULL,
    `file_size` INT,
    `mime_type` VARCHAR(100),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE,
    INDEX `idx_property` (`property_id`),
    INDEX `idx_document_type` (`document_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. FAVORITES TABLE - Saved Properties
-- =====================================================
CREATE TABLE IF NOT EXISTS `favorites` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `property_id` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_favorite` (`user_id`, `property_id`),
    INDEX `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. INQUIRIES TABLE - Property Inquiries
-- =====================================================
CREATE TABLE IF NOT EXISTS `inquiries` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `property_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `agent_id` INT,
    `inquiry_type` ENUM('buy', 'rent', 'information', 'site-visit') DEFAULT 'information',
    `message` TEXT,
    `status` ENUM('new', 'contacted', 'viewed', 'interested', 'not-interested', 'closed') DEFAULT 'new',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`agent_id`) REFERENCES `agents`(`id`) ON DELETE SET NULL,
    INDEX `idx_property` (`property_id`),
    INDEX `idx_user` (`user_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 8. REVIEWS TABLE - Agent Reviews
-- =====================================================
CREATE TABLE IF NOT EXISTS `reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `agent_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `rating` DECIMAL(3, 2) NOT NULL CHECK (rating >= 0 AND rating <= 5),
    `review_text` TEXT,
    `is_verified_transaction` BOOLEAN DEFAULT FALSE,
    `helpful_count` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`agent_id`) REFERENCES `agents`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_agent` (`agent_id`),
    INDEX `idx_rating` (`rating`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 9. SHOPPING CART TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `shopping_cart` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `property_id` INT NOT NULL,
    `quantity` INT DEFAULT 1,
    `price` DECIMAL(15, 2),
    `added_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_cart_item` (`user_id`, `property_id`),
    INDEX `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 10. ORDERS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `order_number` VARCHAR(50) UNIQUE,
    `total_amount` DECIMAL(15, 2) NOT NULL,
    `tax_amount` DECIMAL(10, 2) DEFAULT 0,
    `discount_amount` DECIMAL(10, 2) DEFAULT 0,
    `status` ENUM('pending', 'confirmed', 'completed', 'cancelled', 'refunded') DEFAULT 'pending',
    `payment_method` ENUM('razorpay', 'bank_transfer', 'cheque', 'cash', 'other') DEFAULT 'razorpay',
    `payment_status` ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    `razorpay_order_id` VARCHAR(100),
    `razorpay_payment_id` VARCHAR(100),
    `razorpay_signature` VARCHAR(255),
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user` (`user_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_payment_status` (`payment_status`),
    INDEX `idx_created_at` (`created_at`),
    INDEX `idx_razorpay_order_id` (`razorpay_order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 11. ORDER ITEMS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `property_id` INT NOT NULL,
    `quantity` INT DEFAULT 1,
    `unit_price` DECIMAL(15, 2) NOT NULL,
    `total_price` DECIMAL(15, 2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE RESTRICT,
    INDEX `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 12. ADMIN USERS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(100) UNIQUE NOT NULL,
    `email` VARCHAR(255) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('super_admin', 'admin', 'moderator') DEFAULT 'admin',
    `is_active` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_email` (`email`),
    INDEX `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- SAMPLE DATA - Optional for testing
-- =====================================================

-- Insert sample users
INSERT INTO `users` (`name`, `email`, `password`, `phone`, `role`, `is_verified`, `is_active`) VALUES
('John Buyer', 'buyer@example.com', MD5('password123'), '9876543210', 'buyer', TRUE, TRUE),
('Rajesh Sharma', 'agent@example.com', MD5('agent123'), '9123456789', 'agent', TRUE, TRUE),
('Builder Admin', 'builder@example.com', MD5('builder123'), '9111111111', 'builder', TRUE, TRUE);

-- Insert sample agent (linked to user)
INSERT INTO `agents` (`user_id`, `agency_name`, `agency_type`, `office_city`, `office_state`, `office_pincode`, `is_verified`) VALUES
(2, 'Premium Properties', 'brokerage', 'Mumbai', 'Maharashtra', '400001', TRUE);

-- Insert sample properties
INSERT INTO `properties` (
    `owner_id`, `agent_id`, `title`, `description`, `property_type`, `status`, `price`,
    `address`, `city`, `state`, `zip_code`, `bedrooms`, `bathrooms`, `square_feet`,
    `featured`, `furnishing`, `parking_spaces`, `is_active`
) VALUES
(3, 1, 'Modern Luxury Villa', 'A beautiful modern luxury villa with premium amenities.', 'residential', 'available', 5000000,
'123 Premium Street', 'Mumbai', 'Maharashtra', '400001', 4, 3, 4500, TRUE, 'unfurnished', 2, TRUE),

(3, 1, 'Spacious 3BHK Apartment', 'Newly built spacious apartment in prime location.', 'residential', 'available', 2500000,
'45 Main Road', 'Bangalore', 'Karnataka', '560001', 3, 2, 1800, FALSE, 'semi-furnished', 1, TRUE),

(1, 1, 'Commercial Office Space', 'Modern commercial space for lease.', 'commercial', 'available', 15000000,
'Business Plaza, Tech Park', 'Pune', 'Maharashtra', '411001', 0, 2, 3000, FALSE, 'unfurnished', 3, TRUE);

-- Insert sample property images
INSERT INTO `property_images` (`property_id`, `image_url`, `image_alt_text`, `is_primary`, `display_order`) VALUES
(1, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800', 'Villa Front View', TRUE, 1),
(1, 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800', 'Villa Interior', FALSE, 2),
(2, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800', 'Apartment Exterior', TRUE, 1),
(3, 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=800', 'Office Space', TRUE, 1);

-- Insert sample admin user
INSERT INTO `admin_users` (`username`, `email`, `password`, `role`, `is_active`) VALUES
('admin', 'admin@propertyhunt.com', MD5('admin@123'), 'super_admin', TRUE);
