-- --Database: document_management
-- --Table: documents

-- CREATE DATABASE IF NOT EXISTS `document_management`;

-- USE `document_management`;

-- CREATE TABLE IF NOT EXISTS `documents` (
--     `id` INT AUTO_INCREMENT PRIMARY KEY,
--     `filename` VARCHAR(255) NOT NULL,
--     `original_filename` VARCHAR(255) NOT NULL,
--     `document_type` ENUM('Server', 'Network') NOT NULL,
--     `file_path` VARCHAR(512) NOT NULL,
--     `upload_date` DATETIME DEFAULT CURRENT_TIMESTAMP
-- );

-- -- Basic user table for session management (optional, but good for security)
-- CREATE TABLE IF NOT EXISTS `users` (
--     `id` INT AUTO_INCREMENT PRIMARY KEY,
--     `username` VARCHAR(50) NOT NULL UNIQUE,
--     `password` VARCHAR(255) NOT NULL -- Store hashed passwords!
-- );

-- -- Insert a default user for testing (password: password123)
-- -- In a real application, hash this password securely (e.g., using password_hash())
-- INSERT INTO `users` (`username`, `password`) VALUES ('admin', '$2y$12$GPOTncwyW7ulQs.ArqG2FeTDAlPthJZg5kOgI5uXkvtge7kVy9z3W');