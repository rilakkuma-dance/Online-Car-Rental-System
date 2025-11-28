CREATE DATABASE orders;
use orders;

DROP TABLE IF EXISTS `orders`;
CREATE TABLE orders (
  `order_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_email` VARCHAR(255) NOT NULL,
  `rent_start_date` DATE NOT NULL,
  `rent_end_date` DATE NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `status` ENUM('Pending', 'Confirmed', 'Cancelled') NOT NULL
); 