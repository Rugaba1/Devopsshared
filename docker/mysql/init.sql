CREATE DATABASE IF NOT EXISTS `25rp18168_shareride_db`;
USE `25rp18168_shareride_db`;

CREATE TABLE IF NOT EXISTS `tbl_users` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_firstname` VARCHAR(100) NOT NULL,
  `user_lastname` VARCHAR(100) NOT NULL,
  `user_gender` VARCHAR(20),
  `user_email` VARCHAR(150) NOT NULL UNIQUE,
  `user_password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
