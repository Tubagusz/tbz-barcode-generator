-- Product History Table for Monthly Tracking
-- This table persists even after Clear All

CREATE TABLE IF NOT EXISTS `product_history` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_type` ENUM('ZTE', 'HUAWEI') NOT NULL,
  `year_month` VARCHAR(7) NOT NULL COMMENT 'Format: YYYY-MM',
  `count` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_type_month` (`product_type`, `year_month`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional: Insert some sample data for testing
-- INSERT INTO product_history (product_type, year_month, count) VALUES 
-- ('ZTE', '2024-10', 25),
-- ('ZTE', '2024-11', 42),
-- ('ZTE', '2024-12', 18),
-- ('HUAWEI', '2024-10', 15),
-- ('HUAWEI', '2024-11', 33),
-- ('HUAWEI', '2024-12', 22);
